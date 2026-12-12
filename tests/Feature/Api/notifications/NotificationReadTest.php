<?php

namespace Tests\Feature\Api\notifications;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\CreatesNotifications;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Str;

class NotificationReadTest extends TestCase
{
    use RefreshDatabase,CreatesNotifications;

    public function test_authenticated_user_can_mark_notification_as_read()
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $notification = $this->createNotification($user);

        $response = $this->patchJson("/api/notifications/{$notification->id}/read");

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Notification marked as read']);
        $notification->refresh();
        $this->assertNotNull($notification->read_at);
    }

    public function test_marking_notification_as_read_is_idempotent()
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $notification = $this->createNotification($user);

        $response = $this->patchJson("/api/notifications/{$notification->id}/read");
        
        $response->assertStatus(200);
        $notification->refresh();
        $readingTime = $notification->read_at;
        $this->assertNotNull($readingTime);

        $this->travel(5)->minutes();

        $response = $this->patchJson("/api/notifications/{$notification->id}/read");

        $this->travelBack();
        $response->assertStatus(200);
        $notification->refresh();
        $this->assertEquals($readingTime, $notification->read_at);

    }

    public function test_authenticated_user_cannot_mark_other_users_notification_as_read()
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $notification = $this->createNotification($otherUser);

        $response = $this->patchJson("/api/notifications/{$notification->id}/read");

        $response->assertStatus(404);
        $notification->refresh();
        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'read_at' => null,
        ]);

    }

    public function test_marking_nonexistent_notification_as_read_returns_not_found()
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        $id = Str::uuid()->toString();

        $response = $this->patchJson("/api/notifications/{$id}/read");

        $response->assertStatus(404);
        $response->assertJsonFragment(['message' => 'Notification not found']);
    }

    public function test_guest_cannot_mark_notification_as_read()
    {
        $user = User::factory()->create(['role' => 'user']);
        $notification = $this->createNotification($user);

        $response = $this->patchJson("/api/notifications/{$notification->id}/read");

        $response->assertStatus(401);
        $notification->refresh();
        $this->assertNull($notification->read_at);
    }
}
