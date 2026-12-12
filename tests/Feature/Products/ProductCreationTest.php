<?php

namespace Tests\Feature\Products;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class ProductCreationTest extends TestCase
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

    public function test_admin_can_create_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $category = Category::factory()->create();
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'product.jpg',
                100,
                'image/jpeg'
        );

        $response = $this->post('/products',[
            'name'=> 'Product',
            'description'=> 'Description',
            'category_id'=> $category->id,
            'price'=> 100,
            'stock'=> 10,
            'is_active'=> true,
            'image' => $image,
        ]);

        $response->assertRedirect('/products');

        $this->assertDatabaseHas('products',[
            'name'=> 'Product',
            'description'=> 'Description',
            'category_id'=> $category->id,
            'price'=> 100,
            'stock'=> 10,
            'is_active'=> true,
            'image' => Storage::disk('public')->putFile('products', $image),
        ]);
        
    }
    public function test_normal_user_cannot_create_product(): void{
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $category = Category::factory()->create();
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'product.jpg',
                100,
                'image/jpeg'
        );

        $response = $this->post('/products',[
            'name'=> 'Product',
            'description'=> 'Description',
            'category_id'=> $category->id,
            'price'=> 100,
            'stock'=> 10,
            'is_active'=> true,
            'image' => $image,
        ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('products', [
            'name'=> 'Product',
            'description'=> 'Description',
            'category_id'=> $category->id,
            'price'=> 100,
            'stock'=> 10,
            'is_active'=> true,
            'image' => Storage::disk('public')->putFile('products', $image),
        ]);
    }

    public function test_product_creation_requires_valid_data(): void{
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $category = Category::factory()->create();
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'product.jpg',
                100,
                'image/jpeg'
        );

        $response = $this->post('/products',[
            'description'=> 'Description',
            'category_id'=> $category->id,
            'price'=> 100,
            'stock'=> 10,
            'is_active'=> true,
            'image' => $image,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('products', [
            'name'=> 'Product',
        ]);
    }

    public function test_product_creation_requires_existing_category(): void{
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $category = Category::factory()->create();
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'product.jpg',
                100,
                'image/jpeg'
        );

        $response = $this->post('/products',[
            'name'=> 'Product',
            'description'=> 'Description',
            'category_id'=> 100,
            'price'=> 100,
            'stock'=> 10,
            'is_active'=> true,
            'image' => $image,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('category_id');

        $this->assertDatabaseMissing('products', [
            'name'=> 'Product',
        ]);
    }
}
