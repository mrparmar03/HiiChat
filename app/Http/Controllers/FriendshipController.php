<?php

namespace App\Http\Controllers;

use App\Models\FriendRequests;
use App\Models\Friends;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FriendshipController extends Controller
{
    public function sendRequest(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        $receiver = User::find($request->receiver_id);

        $friendRequest = FriendRequests::create([
            'sender_id' => $user->id,
            'receiver_id' => $receiver->id,
        ]);

        return response()->json(['message' => 'Friend request sent successfully', 'friend_request' => $friendRequest], 201);
    }

    public function acceptRequest(Request $request)
    {
        $request->validate([
            'friend_request_id' => 'required|exists:friend_requests,id',
        ]);

        $user = Auth::user();

        $friendRequest = FriendRequests::where('id', $request->friend_request_id)
            ->where('receiver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$friendRequest) {
            return response()->json([
                'message' => 'Unauthorized or invalid friend request'
            ], 403);
        }

        $friendRequest->update([
            'status' => 'accepted'
        ]);

        $senderId = $friendRequest->sender_id;
        $receiverId = $friendRequest->receiver_id;

        Friends::firstOrCreate([
            'user_id' => $senderId,
            'friend_id' => $receiverId,
        ]);

        Friends::firstOrCreate([
            'user_id' => $receiverId,
            'friend_id' => $senderId,
        ]);


        return response()->json(['message' => 'Friend request accepted successfully', 'friend_request' => $friendRequest], 200);
    }

    public function declineRequest(Request $request)
    {
        $request->validate([
            'friend_request_id' => 'required|exists:friend_requests,id',
        ]);

        $user = Auth::user();

        $friendRequest = FriendRequests::where('id', $request->friend_request_id)
            ->where('receiver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$friendRequest) {
            return response()->json([
                'message' => 'Unauthorized or invalid friend request'
            ], 403);
        }

        $friendRequest->update([
            'status' => 'declined'
        ]);

        return response()->json(['message' => 'Friend request declined successfully', 'friend_request' => $friendRequest], 200);
    }


    public function withdrawRequest(Request $request)
    {
        $request->validate([
            'friend_request_id' => 'required|exists:friend_requests,id',
        ]);

        $user = Auth::user();

        $friendRequest = FriendRequests::where('id', $request->friend_request_id)
            ->where('sender_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$friendRequest) {
            return response()->json([
                'message' => 'Unauthorized or friend request not withdrawable'
            ], 403);
        }

        $friendRequest->delete();

        return response()->json([
            'message' => 'Friend request withdrawn successfully'
        ], 200);
    }
    public function removeFriend(Request $request)
    {
        $request->validate([
            'friend_id' => 'required|exists:users,id',
        ]);

        $userId = Auth::id();
        $friendId = $request->friend_id;

        Friends::where(function ($q) use ($userId, $friendId) {
            $q->where('user_id', $userId)
                ->where('friend_id', $friendId);
        })->orWhere(function ($q) use ($userId, $friendId) {
            $q->where('user_id', $friendId)
                ->where('friend_id', $userId);
        })->delete();

        return response()->json([
            'message' => 'Friend removed successfully'
        ]);
    }


    public function getRequestsForSender()
    {
        $user = Auth::user();

        $friendRequests = FriendRequests::where('sender_id', $user->id)->get();

        return response()->json([
            'username' => $user->username,
            'friend_requests' => $friendRequests
        ], 200);
    }

    public function getRequestsForReceiver()
    {
        $user = Auth::user();

        $friendRequests = FriendRequests::where('receiver_id', $user->id)->get();

        return response()->json([
            'username' => $user->username,
            'friend_requests' => $friendRequests
        ], 200);
    }

    public function getFriends()
    {
        $user = Auth::user();
        $userId = $user->id;

        $friends = Friends::where('user_id', $userId)
            ->whereExists(function ($query) use ($userId) {
                $query->selectRaw(1)
                    ->from('friends as f2')
                    ->whereColumn('f2.user_id', 'friends.friend_id')
                    ->whereColumn('f2.friend_id', 'friends.user_id')
                    ->where('f2.friend_id', $userId);
            })
            ->with('friend')
            ->get()
            ->pluck('friend');
        // $friends = User::where('id', '!=', $user->id)->get();
        // dd($friends);
        return response()->json(['friends' => $friends], 200);
    }




    public function index()
    {
        $user = Auth::user();

        $userId = $user->id;
        $friends = Friends::where('user_id', $userId)
            ->whereExists(function ($query) use ($userId) {
                $query->selectRaw(1)
                    ->from('friends as f2')
                    ->whereColumn('f2.user_id', 'friends.friend_id')
                    ->whereColumn('f2.friend_id', 'friends.user_id')
                    ->where('f2.friend_id', $userId);
            })
            ->with('friend')
            ->get()
            ->pluck('friend');

        return view('userView/friendList', ['friends' => $friends]);
    }
}
