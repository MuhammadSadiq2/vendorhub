<?php

namespace Tests\Feature\Api\orders;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use App\Jobs\SendOrderConfirmationEmail;

class ResendConfirmationEmailTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    public function test_admin_can_resend_confirmation_email(): void
    {
        Queue::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id, 'confirmation_email_sent_at' => now()]);
        $response = $this->postJson("/api/orders/{$order->id}/resend-conf-mail");
        $response->assertStatus(202);
        Queue::assertPushed(
            SendOrderConfirmationEmail::class,
            function (SendOrderConfirmationEmail $job) use ($order) {
                return $job->order->id === $order->id
                    && $job->force === true;
            }
        );        
    }

    public function test_order_owner_can_resend_confirmation_email(): void
    {
        Queue::fake();
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        $order = Order::factory()->create(['user_id' => $user->id, 'confirmation_email_sent_at' => now()]);
        $response = $this->postJson("/api/orders/{$order->id}/resend-conf-mail");

        $response->assertStatus(202);
        Queue::assertPushed(
            SendOrderConfirmationEmail::class,
            function (SendOrderConfirmationEmail $job) use ($order) {
                return $job->order->id === $order->id
                    && $job->force === true;
            }
        );        
    }

    public function test_another_user_cannot_resend_confirmation_email(): void
    {
        Queue::fake();
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user2);
        $order = Order::factory()->create(['user_id' => $user1->id, 'confirmation_email_sent_at' => now()]);
        $response = $this->postJson("/api/orders/{$order->id}/resend-conf-mail");

        $response->assertForbidden();
        Queue::assertNotPushed(SendOrderConfirmationEmail::class);
    }

    public function test_guest_cannot_resend_confirmation_email(): void
    {
        Queue::fake();
        $user = User::factory()->create(['role' => 'user']);
        $order = Order::factory()->create(['user_id' => $user->id, 'confirmation_email_sent_at' => now()]);
        $response = $this->postJson("/api/orders/{$order->id}/resend-conf-mail");

        $response->assertUnauthorized();
        Queue::assertNotPushed(SendOrderConfirmationEmail::class);
    }

    public function test_resending_confirmation_email_for_nonexistent_order_returns_not_found(): void
    {
        Queue::fake();
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        $response = $this->postJson("/api/orders/99999/resend-conf-mail");

        $response->assertNotFound();
        Queue::assertNotPushed(SendOrderConfirmationEmail::class);
    }

    public function test_resend_confirmation_email_requests_are_rate_limited(): void
    {
        Queue::fake();
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        $order = Order::factory()->create(['user_id' => $user->id, 'confirmation_email_sent_at' => now()]);
        for ($i = 0; $i < 3; $i++) {
            $response = $this->postJson("/api/orders/{$order->id}/resend-conf-mail");
            $response->assertStatus(202);
        }
        $response = $this->postJson("/api/orders/{$order->id}/resend-conf-mail");
        $response->assertTooManyRequests();

    }

}
