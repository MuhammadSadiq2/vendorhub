<?php

namespace Tests\Feature\Api\products;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Laravel\Sanctum\Sanctum;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_only_view_active_products(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $activeProducts = Product::factory()->count(3)->create([
            'is_active' => true,
            'category_id' => $category->id,
            ]);
        $inactiveProducts = Product::factory()->count(2)->create([
            'is_active' => false,
            'category_id' => $category->id,
        ]);
        $response = $this->getJson('/api/products');

        $response->assertStatus(200);
        $ids = collect($response->json('data'))->pluck('id');
        foreach ($activeProducts as $product) {
            $this->assertContains($product->id, $ids);
        }

        foreach ($inactiveProducts as $product) {
            $this->assertNotContains($product->id, $ids);
        };
    }    
        public function test_authenticated_user_can_only_view_active_products(): void
        {
            $category = Category::factory()->create(['is_active' => true]);
            $activeProducts = Product::factory()->count(3)->create([
                'is_active' => true,
                'category_id' => $category->id,
            ]);
            $inactiveProducts = Product::factory()->count(2)->create([
                'is_active' => false,
                'category_id' => $category->id
            ]);
            $user = User::factory()->create();
            $token = $user->createToken('auth_token')->plainTextToken;
            $response = $this->withHeader('Authorization', "Bearer {$token}")
                ->getJson('/api/products');
            $response->assertStatus(200);
            $ids = collect($response->json('data'))->pluck('id');
            foreach ($activeProducts as $product) {
                $this->assertContains($product->id, $ids);
            }
            foreach ($inactiveProducts as $product) {
                $this->assertNotContains($product->id, $ids);
            }
        }

        public function test_admin_can_view_all_products(): void
        {
            $activeProducts = Product::factory()->count(3)->create(['is_active' => true]);
            $inactiveProducts = Product::factory()->count(2)->create(['is_active' => false]);
            $admin = User::factory()->create(['role' => 'admin']);
            $token = $admin->createToken('auth_token')->plainTextToken;

            $response = $this->withToken($token)->getJson('/api/products');

            $response->assertStatus(200);
            $ids = collect($response->json('data'))->pluck('id');
            foreach ($activeProducts as $product) {
                $this->assertContains($product->id, $ids);
            }

            foreach ($inactiveProducts as $product) {
                $this->assertContains($product->id, $ids);
            }
        }

        public function test_products_are_paginated_correctly(): void
        {
            $category = Category::factory()->create(['is_active' => true]);
            $products = Product::factory()->count(25)->create([
                'is_active' => true,
                'category_id' => $category->id
            ]);

            $response = $this->getJson('/api/products?page=1');

            $response->assertStatus(200);
            $response->assertJsonCount(10, 'data');
            $this->assertNotNull($response->json('meta'));

            $response = $this->getJson('/api/products?page=3');
            $response->assertStatus(200);
            $data = $response->json('data');
            $this->assertCount(5, $data);
            $response->assertJsonPath('meta.current_page', 3);
            $response->assertJsonPath('meta.total', 25);
        }

        public function test_guest_can_view_active_product(): void
        {
            $category = Category::factory()->create(['is_active' => true]);
            $product = Product::factory()->create([
                'is_active' => true,
                'category_id' => $category->id
            ]);

            $response = $this->getJson("/api/products/{$product->id}");

            $response->assertStatus(200);
            $response->assertJsonPath('data.id', $product->id);
            $response->assertJsonPath('data.name', $product->name);
            $response->assertJsonPath('data.slug', $product->slug);
            $response->assertJsonPath('data.description', $product->description);
            $response->assertJsonPath('data.category.id', $product->category_id);
        }
        
        public function test_guest_cannot_view_inactive_product(): void
        {
            $category = Category::factory()->create(['is_active' => true]);
            $product = Product::factory()->create(['is_active' => false, 'category_id' => $category->id]);
            $response = $this->getJson("/api/products/{$product->id}");
            $response->assertNotFound();
            $response->assertJsonMissingPath('data');
        }
        public function test_authenticated_user_cannot_view_inactive_product(): void
        {
            $category = Category::factory()->create(['is_active' => true]);
            $product = Product::factory()->create(['is_active' => false, 'category_id' => $category->id]);
            $user = User::factory()->create();
            $token = $user->createToken('auth_token')->plainTextToken;
            $response = $this->withToken($token)->getJson("/api/products/{$product->id}");
            $response->assertNotFound();
            $response->assertJsonMissingPath('data');
        }
        public function test_admin_can_view_inactive_product(): void
        {
            $product = Product::factory()->create(['is_active' => false]);
            $admin = User::factory()->create(['role' => 'admin']);
            $token = $admin->createToken('auth_token')->plainTextToken;
            $response = $this->withToken($token)->getJson("/api/products/{$product->id}");
            $response->assertStatus(200);
            $response->assertJsonPath('data.id', $product->id);
        }
        public function test_nonexistent_product_returns_not_found(): void
        {
            $response = $this->getJson('/api/products/99999');
            $response->assertNotFound();
            $response->assertJsonMissingPath('data');
        }

        public function test_guest_cannot_see_admin_only_product_fields(): void
        {
            $category = Category::factory()->create(['is_active' => true]);
            $product = Product::factory()->create([
                'is_active' => true,
                'stock' => 15,
                'category_id' => $category->id
            ]);

            $response = $this->getJson("/api/products/{$product->id}");

            $response->assertOk();
            $response->assertJsonPath('data.in_stock', true);
            $response->assertJsonMissingPath('data.stock');
            $response->assertJsonMissingPath('data.is_active');
        }
        public function test_authenticated_user_cannot_see_admin_only_product_fields(): void
        {
            $category = Category::factory()->create(['is_active' => true]);
            $product = Product::factory()->create([
                'is_active' => true,
                'stock' => 0,
                'category_id' => $category->id
            ]);
            $user = User::factory()->create();
            $token = $user->createToken('auth_token')->plainTextToken;
            $response = $this->withToken($token)->getJson("/api/products/{$product->id}");
            $response->assertOk();
            $response->assertJsonPath('data.in_stock', false);
            $response->assertJsonMissingPath('data.stock');
            $response->assertJsonMissingPath('data.is_active');
        }

        public function test_admin_can_see_admin_only_product_fields(): void
        {
            $product = Product::factory()->create([
                'is_active' => false,
                'stock' => 15,
            ]);
            $admin = User::factory()->create(['role' => 'admin']);
            $token = $admin->createToken('auth_token')->plainTextToken;
            $response = $this->withToken($token)->getJson("/api/products/{$product->id}");
            $response->assertOk();
            $response->assertJsonPath('data.in_stock', true);
            $response->assertJsonPath('data.stock', 15);
            $response->assertJsonPath('data.is_active', false);
        }
    }

