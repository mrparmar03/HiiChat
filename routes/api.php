<?php

use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/user/login', [UserController::class, 'login']);
Route::post('/user/create', [UserController::class, 'create']);


Route::group(['middleware' => ['auth:sanctum']], function () {

    // Friendship routes
    Route::post('/friend-request/send', [FriendshipController::class, 'sendRequest']);
    Route::post('/friend-request/accept', [FriendshipController::class, 'acceptRequest']);
    Route::post('/friend-request/decline', [FriendshipController::class, 'declineRequest']);
    Route::get('/friendship/requestsForSender', [FriendshipController::class, 'getRequestsForSender']);
    Route::get('/friendship/requestsForReceiver', [FriendshipController::class, 'getRequestsForReceiver']);
    Route::get('/friendship/friends', [FriendshipController::class, 'getFriends']);
    Route::post('/friendship/withdraw', [FriendshipController::class, 'withdrawRequest']);
    Route::post('/friendship/remove', [FriendshipController::class, 'removeFriend']);


    Route::get('/user/profile', function (Request $request) {
        return $request->user();
    });
});
