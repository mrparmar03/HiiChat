<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\MessageController;
use App\Models\Friends;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

Broadcast::routes(['middleware' => ['auth']]);

Route::get('/', fn() => view('welcome'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn() => view('userView/dashboard'))->name('dashboard');

    Route::get('/friends', [FriendshipController::class, 'index'])->name('friends.index');

    Route::get('/chat/user/{friend}', function ($friendId) {
        $exists = \App\Models\Friends::where(function ($q) use ($friendId) {
            $q->where('user_id', Auth::id())
                ->where('friend_id', $friendId);
        })->orWhere(function ($q) use ($friendId) {
            $q->where('user_id', $friendId)
                ->where('friend_id', Auth::id());
        })->exists();

        abort_if(!$exists, 403);

        $friend = \App\Models\User::findOrFail($friendId);

        return view('userView/chat', [
            'friendId' => $friend->id,
            'friend' => $friend,
        ]);
    })->name('chat.open');





    Route::get('/chat/{friend}', [MessageController::class, 'fetch']);
    Route::post('/chat/send', [MessageController::class, 'send']);
});
