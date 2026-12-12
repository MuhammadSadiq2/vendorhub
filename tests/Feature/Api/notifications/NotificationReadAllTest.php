<?php

namespace Tests\Feature\Api\notifications;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\Traits\CreatesNotifications;
use Illuminate\Support\Str;

class NotificationReadAllTest extends TestCase
{
    use RefreshDatabase, CreatesNotifications;

    public function test_authenticated_user_can_mark_all_notifications_as_read()
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $readNotifications = [];
        $unreadNotifications = [];

        for ($i = 0; $i < 3; $i++) {
            $readNotifications[] = $this->createNotification($user, true);
        }
        for ($i = 0; $i < 2; $i++) {
            $unreadNotifications[] = $this->createNotification($user);
        }
        
        $this->travel(5)->minutes();

        $response = $this->patchJson('/api/notifications/read-all');

        $this->travelBack();

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'All notifications marked as read']);
        
        foreach ($readNotifications as $notification) {
            $this->assertEquals(
            $notification->read_at,
            $notification->fresh()->read_at
        );
        }
        foreach ($unreadNotifications as $notification) {

            $this->assertNotNull($notification->fresh()->read_at);
        }

    }

    public function test_marking_all_notifications_as_read_does_not_affect_other_users()
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $unreadNotifications1 = [];
        $unreadNotifications2 = [];

        for ($i = 0; $i < 3; $i++) {
            $unreadNotifications1[] = $this->createNotification($user);
        }
        for ($i = 0; $i < 2; $i++) {
            $unreadNotifications2[] = $this->createNotification($otherUser);
        }
        
        $response = $this->patchJson('/api/notifications/read-all');

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'All notifications marked as read']);
        
        foreach ($unreadNotifications1 as $notification) {
            $this->assertNotNull($notification->fresh()->read_at);
        }
        foreach ($unreadNotifications2 as $notification) {

            $this->assertNull($notification->fresh()->read_at);
        }
        
    }

    public function test_guest_cannot_mark_all_notifications_as_read()
    {
        $user = User::factory()->create(['role' => 'user']);
        $unreadNotifications = [];
        for ($i = 0; $i < 3; $i++) {
            $unreadNotifications[] = $this->createNotification($user);
        }
        $response = $this->patchJson('/api/notifications/read-all');

        $response->assertStatus(401);
        foreach ($unreadNotifications as $notification) {
            $this->assertNull($notification->fresh()->read_at);
        }
    }
    
}
