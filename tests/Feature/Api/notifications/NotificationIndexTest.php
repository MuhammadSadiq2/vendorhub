<?php

namespace Tests\Feature\Api\notifications;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Notifications\OrderPlacedNotification;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Str;
use Illuminate\Notifications\DatabaseNotification;
use Tests\Traits\CreatesNotifications;


class NotificationIndexTest extends TestCase
{
    use RefreshDatabase,CreatesNotifications;

    public function test_authenticated_user_can_view_all_own_notifications_by_default()
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        for ($i = 0; $i < 3; $i++) {
            $unreadNotifications[] = $this->createNotification($user, false);
        }
        for ($i = 0; $i < 2; $i++) {
            $readNotifications[] = $this->createNotification($user, true);
        }
        $response = $this->getJson("/api/notifications");

        $notifications = collect($response->json('data'));
        $response->assertStatus(200);
        $response->assertJsonCount(5, 'data');
        foreach ($readNotifications as $notification) {
            $actual = $notifications->firstWhere('id', $notification->id);
            $this->assertNotNull($actual);
            $this->assertNotNull($actual['read_at']);
            $this->assertTrue($actual['is_read']);
        }
        foreach ($unreadNotifications as $notification) {
            $actual = $notifications->firstWhere('id', $notification->id);
            $this->assertNotNull($actual);
            $this->assertNull($actual['read_at']);
            $this->assertFalse($actual['is_read']);
        }
    }

    public function test_authenticated_user_can_filter_unread_notifications(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $unreadNotifications = [];
        $readNotifications = [];

        for ($i = 0; $i < 3; $i++) {
            $unreadNotifications[] = $this->createNotification($user);
        }

        for ($i = 0; $i < 2; $i++) {
            $readNotifications[] = $this->createNotification($user, true);
        }

        $response = $this->getJson('/api/notifications?status=unread');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');

        $ids = collect($response->json('data'))->pluck('id');

        foreach ($unreadNotifications as $notification) {
            $this->assertContains($notification->id, $ids);
        }

        foreach ($readNotifications as $notification) {
            $this->assertNotContains($notification->id, $ids);
        }
    }

    public function test_authenticated_user_can_filter_read_notifications(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $unreadNotifications = [];
        $readNotifications = [];

        for ($i = 0; $i < 3; $i++) {
            $unreadNotifications[] = $this->createNotification($user);
        }

        for ($i = 0; $i < 2; $i++) {
            $readNotifications[] = $this->createNotification($user, true);
        }

        $response = $this->getJson('/api/notifications?status=read');

        $response->assertStatus(200);
        $response->assertJsonCount(2, 'data');

        $ids = collect($response->json('data'))->pluck('id');

        foreach ($readNotifications as $notification) {
            $this->assertContains($notification->id, $ids);
        }

        foreach ($unreadNotifications as $notification) {
            $this->assertNotContains($notification->id, $ids);
        }
    }

    public function test_authenticated_user_cannot_view_other_users_notifications(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        $ownNotifications = [];
        $otherNotifications = [];
        for ($i = 0; $i < 3; $i++) {
            $ownNotifications[] = $this->createNotification($user);
        }
        for ($i = 0; $i < 2; $i++) {
            $otherNotifications[] = $this->createNotification($otherUser);
        }
        $response = $this->getJson('/api/notifications');
        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
        $ids = collect($response->json('data'))->pluck('id');
        foreach ($ownNotifications as $notification) {
            $this->assertContains($notification->id, $ids);
        }
        foreach ($otherNotifications as $notification) {
            $this->assertNotContains($notification->id, $ids);
        }   
    }

    public function test_notifications_are_paginated_correctly(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        for ($i = 0; $i < 25; $i++) {
            $this->createNotification($user);
        }
        for ($i = 0; $i < 5; $i++) {
            $this->createNotification($user, true);
        }

        $response = $this->getJson('/api/notifications?status=unread');

        $response->assertStatus(200);
        $response->assertJsonCount(10, 'data');
        $response->assertJsonPath('meta.current_page', 1);
        $response->assertJsonPath('meta.per_page', 10);
        $response->assertJsonPath('meta.last_page', 3);
        $response->assertJsonPath('meta.total', 25);

        $lastPage = $this->getJson('/api/notifications?status=unread&page=3');
        $lastPage->assertStatus(200);
        $lastPage->assertJsonCount(5, 'data');
        $lastPage->assertJsonPath('meta.current_page', 3);
        $lastPage->assertJsonPath('meta.per_page', 10);
        $lastPage->assertJsonPath('meta.last_page', 3);
        $lastPage->assertJsonPath('meta.total', 25);
        $nextPageUrl = $response->json('links.next');
        $this->assertStringContainsString('status=unread', $nextPageUrl);

    }

    public function test_invalid_notification_status_filter_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        $response = $this->getJson('/api/notifications?status=invalid');
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('status');
    }

    public function test_guest_cannot_view_notifications(): void
    {
        $response = $this->getJson('/api/notifications');
        $response->assertStatus(401);
    }
}
