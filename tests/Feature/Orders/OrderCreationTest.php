<?php

namespace Tests\Feature\Orders;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;


class OrderCreationTest extends TestCase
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

public function test_authenticated_user_can_create_order(){
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory(['is_active'=>true])->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true,
            'category_id' => $category->id
        ]);
        $this->withSession([
                'cart' => [
                $product->id => 2
                ]
        ]);
        $response = $this->post('/orders');
        $response->assertRedirect('/orders');
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'pending',
            'total' => 200,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
            'product_name' => $product->name,
        ]);
        $last_order = $user->orders()->latest()->first();
        $this->assertDatabaseHas('order_items', [
            'order_id' => $last_order->id
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);
        $response->assertSessionMissing('cart');
        
    }

    public function test_user_cannot_create_order_with_inactive_product(){
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => false
        ]);
        $this->withSession([
                'cart' => [
                $product->id => 2
                ]
        ]);
        $response = $this->post('/orders');
        $response->assertStatus(422);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseHas('products', [
        'id' => $product->id,
          'stock' => 10,
        ]);
        
    }
    public function test_user_cannot_create_order_with_out_of_stock_product(){
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 1,
            'is_active' => true
        ]);
        $this->withSession([
                'cart' => [
                $product->id => 2
                ]
        ]);
        $response = $this->post('/orders');
        $response->assertStatus(422);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseHas('products', [
        'id' => $product->id,
          'stock' => 1,
        ]);
        $response->assertSessionHas('cart');
    }

    public function test_user_cannot_create_order_with_empty_cart(){
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 1,
            'is_active' => true
        ]);
        $this->withSession([
                'cart' => []
        ]);
        $response = $this->post('/orders');
        $response->assertRedirect('/orders');
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        
    }

    public function test_user_cannot_order_product_with_inactive_category(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create([
            'is_active' => false
        ]);
        $product = Product::factory()->for($category)->create([
            'price' => 100,
            'stock' => 10,
            'is_active' => true
        ]);
        $this->withSession([
                'cart' => [
                $product->id => 2
                ]
        ]);
        $response = $this->post('/orders');
        $response->assertStatus(422);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseHas('products', [
        'id' => $product->id,
          'stock' => 10,
        ]);
        $response->assertSessionHas('cart');
    }
    
}
