<?php

namespace Tests\Feature\Orders;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Events\OrderPlaced;
use App\Models\Category;
use Illuminate\Support\Facades\Event;
use App\Models\User;
use App\Models\Product;

class OrderEventTest extends TestCase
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

    public function test_order_placed_event_is_dispatched_after_successful_order(): void
    {
        Event::fake();
        $product = Product::factory()->for(Category::factory()->state(['is_active' => true]))->create([
            'is_active' => true,
            'stock' => 10,
        ]);

        $this->withSession([
            'cart' => [
                $product->id => 2,
            ],
        ]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/orders');
        $response->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
        Event::assertDispatched(OrderPlaced::class, function ($event) use ($user) {
            return $event->order->user_id === $user->id;
        });

    }
    public function test_order_placed_event_is_not_dispatched_when_order_fails(): void
    {
        Event::fake();
        $product = Product::factory()->for(Category::factory()->state(['is_active' => true]))->create([
            'is_active' => true,
            'stock' => 1,
        ]);

        $this->withSession([
            'cart' => [
                $product->id => 2,
            ],
        ]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/orders');
        
        $response->assertStatus(422);
        $this->assertEquals(1, $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        Event::assertNotDispatched(OrderPlaced::class);

    }
}
