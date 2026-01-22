<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Messages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{


    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string'
        ]);

        $message = Messages::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message);
    }


    public function fetch($friendId)
    {
        if (!is_numeric($friendId)) {
            return response()->json([]);
        }

        return Messages::where(function ($q) use ($friendId) {
            $q->where('sender_id', auth()->id())
                ->where('receiver_id', $friendId);
        })->orWhere(function ($q) use ($friendId) {
            $q->where('sender_id', $friendId)
                ->where('receiver_id', auth()->id());
        })
            ->orderBy('created_at')
            ->get();
    }
}
