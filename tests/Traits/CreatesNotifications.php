<?php

namespace Tests\Traits;

use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;
use App\Notifications\OrderPlacedNotification;

trait CreatesNotifications
{
    protected function createNotification(
        User $user,
        bool $isRead = false
    ): DatabaseNotification {
        return $user->notifications()->create([
            'id' => Str::uuid()->toString(),
            'type' => OrderPlacedNotification::class,
            'data' => [
                'title' => 'Test Notification',
                'message' => 'Test Message',
                'order_id' => 1,
            ],
            'read_at' => $isRead ? now() : null,
        ]);
    }
}