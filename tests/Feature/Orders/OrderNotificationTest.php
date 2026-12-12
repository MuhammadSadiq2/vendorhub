<?php

namespace Tests\Feature\Orders;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Events\OrderPlaced;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

class OrderNotificationTest extends TestCase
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

    public function test_all_admins_receive_new_order_notification(): void
    {
        Notification::fake();
        Queue::fake();
        $admins = User::factory()->count(5)->create(['role' => 'admin']);
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create();
        event(new OrderPlaced($order));
        Notification::assertSentTo($admins, OrderPlacedNotification::class, function ($notification) use ($order) {
            return $notification->order->id === $order->id;
        });
        
    }

    public function test_normal_users_do_not_receive_new_order_notification(): void
    {
        Notification::fake();
        Queue::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $users = User::factory()->count(5)->create(['role' => 'user']);
        $order = Order::factory()->for($users->first())->create();
        event(new OrderPlaced($order));
        Notification::assertNotSentTo($users, OrderPlacedNotification::class);
        Notification::assertSentTo($admin, OrderPlacedNotification::class, function ($notification) use ($order) {
            return $notification->order->id === $order->id;
        });
    }

    public function test_order_notification_is_stored_in_database(): void
    {
        Queue::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'total' => 200    
        ]);
        event(new OrderPlaced($order));

        $this->assertEquals(1, $admin->notifications()->count());
        $notification = $admin->notifications()->firstOrFail();
        $this->assertNull($notification->read_at);
        $this->assertEquals(
            $order->id,
            $notification->data['order_id']
        );
        $this->assertEquals("New Order #" . $order->id, $notification->data['title']);
        $this->assertEquals('Total: ' . $order->total, $notification->data['message']);
        $this->assertSame(
            OrderPlacedNotification::class,
            $notification->type
        );

    }
}
