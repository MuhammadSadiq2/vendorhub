<?php

namespace Tests\Feature\Orders;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class OrderCancellationTest extends TestCase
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

    public function test_user_can_cancel_his_pending_order(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);
        $order = $user->orders()->create([
            'status' => 'pending',
            'total' => 200,
        ]);
        $order_item = OrderItem::factory()->for($product)->create(
            [
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 2,
                'price' => 100,
                'product_name' => $product->name
            ]
        );

        $response = $this->put("/orders/{$order->id}/cancel");

        $response->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled'
        ]);
        $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'stock' => 12,
        ]);
        $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        ]);
    }
    public function test_user_cannot_cancel_the_same_order_twice(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);
        $order = $user->orders()->create([
            'status' => 'pending',
            'total' => 200,
        ]);
        $order_item = OrderItem::factory()->for($product)->create(
            [
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 2,
                'price' => 100,
                'product_name' => $product->name
            ]
        );

        $response = $this->put("/orders/{$order->id}/cancel");
        $response2 = $this->put("/orders/{$order->id}/cancel");

        $response->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled'
        ]);
        $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'stock' => 12,
        ]);
        $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        ]);
    }
    public function test_user_cannot_cancel_another_users_order(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $another_user = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);
        $order = $another_user->orders()->create([
            'status' => 'pending',
            'total' => 200,
        ]);
        $order_item = OrderItem::factory()->for($product)->create(
            [
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 2,
                'price' => 100,
                'product_name' => $product->name
            ]
        );

        $response = $this->put("/orders/{$order->id}/cancel");

        $response->assertStatus(403);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending'
        ]);
        $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'stock' => 10,
        ]);
    }
    public function test_user_cannot_cancel_confirmed_order(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);
        $order = $user->orders()->create([
            'status' => 'confirmed',
            'total' => 200,
        ]);
        $order_item = OrderItem::factory()->for($product)->create(
            [
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 2,
                'price' => 100,
                'product_name' => $product->name
            ]
        );

        $response = $this->put("/orders/{$order->id}/cancel");

        $response->assertStatus(403);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed'
        ]);
        $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'stock' => 10,
        ]);
    }
}
