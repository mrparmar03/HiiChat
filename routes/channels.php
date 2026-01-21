<?php

use Illuminate\Support\Facades\Broadcast;

// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });


// Broadcast::channel('chat.{userId}', function ($user, $userId) {
//     return (int) $user->id === (int) $userId;
// });
Broadcast::channel('chat.{id}', function ($user, $id) {
    // A user can only listen to the channel matching their OWN ID
    return (int) $user->id === (int) $id;
});
