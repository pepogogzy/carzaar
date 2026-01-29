<?php

use App\Models\Message;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('message.{messageId}', function ($user, $messageId) {
    $message = Message::findOrFail($messageId);

    return $user->id === $message->buyer_id || $user->id === $message->seller_id;
});
