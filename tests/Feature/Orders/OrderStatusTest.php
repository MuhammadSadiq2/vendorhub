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

class OrderStatusTest extends TestCase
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
    public function test_admin_can_confirm_pending_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['status' => 'pending', 'total' => 200]);
        $orderItem = OrderItem::factory()->for($product)->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
            'product_name' => $product->name
        ]);

        $response = $this->put("/orders/{$order->id}/update-status",
        [
            'newStatus' => 'confirmed'
        ]);
        $response->assertRedirect('/orders');
        
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed'
        ]);
        
    }
    public function test_admin_can_mark_confirmed_order_as_delivered(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['status' => 'confirmed', 'total' => 200]);
        $orderItem = OrderItem::factory()->for($product)->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
            'product_name' => $product->name
        ]);

        $response = $this->put("/orders/{$order->id}/update-status",
        [
            'newStatus' => 'delivered'
        ]);
        $response->assertRedirect('/orders');
        
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'delivered'
        ]);
    }

    public function test_admin_cannot_mark_pending_order_as_delivered(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['status' => 'pending', 'total' => 200]);
        $orderItem = OrderItem::factory()->for($product)->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
            'product_name' => $product->name
        ]);

        $response = $this->put("/orders/{$order->id}/update-status",
        [
            'newStatus' => 'delivered'
        ]);
        $response->assertStatus(403);
        
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending'
        ]);
    }

    public function test_normal_user_cannot_update_order_status(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);

        $order = Order::factory()->for($user)->create(['status' => 'pending', 'total' => 200]);
        $orderItem = OrderItem::factory()->for($product)->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
            'product_name' => $product->name
        ]);

        $response = $this->put("/orders/{$order->id}/update-status",
        [
            'newStatus' => 'confirmed'
        ]);
        $response->assertStatus(403);
        
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending'
        ]);
    }
}
