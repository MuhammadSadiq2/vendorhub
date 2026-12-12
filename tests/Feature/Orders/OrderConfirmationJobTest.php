<?php

namespace Tests\Feature\Orders;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Jobs\SendOrderConfirmationEmail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Events\OrderPlaced;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;


class OrderConfirmationJobTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_order_placed_listener_dispatches_confirmation_job(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);
        $order = Order::factory()->for($user)->create(['status' => 'pending']);

        OrderItem::factory()->for($order)->for($product)->create([
            'quantity' => 1,
            'price' => $product->price,
        ]);

        OrderPlaced::dispatch($order);

        Queue::assertPushed(SendOrderConfirmationEmail::class, 1);
        Queue::assertPushed(SendOrderConfirmationEmail::class, function ($job) use ($order) {
            return $job->order->id === $order->id;
        });
    }
    public function test_confirmation_job_sends_email_and_updates_order(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);
        $order = Order::factory()->for($user)->create([
            'status' => 'pending',
            'confirmation_email_sent_at' => null,
        ]);

        OrderItem::factory()->for($order)->for($product)->create([
            'quantity' => 1,
            'price' => $product->price,
        ]);

        (new SendOrderConfirmationEmail($order))->handle();

        $this->assertNotNull($order->fresh()->confirmation_email_sent_at);

        Mail::assertSent(OrderConfirmationMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }

    public function test_confirmation_email_is_not_sent_twice(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create([
            'status' => 'pending',
            'confirmation_email_sent_at' => now()->subMinutes(5),
        ]);


        (new SendOrderConfirmationEmail($order))->handle();

        Mail::assertNothingSent();
    }

    public function test_confirmation_email_can_be_resent_when_forced(): void
    {
        Mail::fake();
        $this->freezeTime();
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create([
            'status' => 'pending',
            'confirmation_email_sent_at' => now()->subMinutes(5),
        ]);

        (new SendOrderConfirmationEmail($order, true))->handle();
        Mail::assertSent(OrderConfirmationMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'confirmation_email_sent_at' => now(),
        ]);
    }
}
