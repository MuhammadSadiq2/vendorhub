<?php

namespace Tests\Feature\Products;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_a_product(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);
        $category = Category::factory()->create();
        $image = UploadedFile::fake()->create('product.jpg', 100, 'image/jpeg');
        $product = Product::factory()->create([
            'name' => 'Product 1',
            'description' => 'Description 1',
            'category_id' => $category->id,
            'price' => 100,
            'stock' => 10,
            'is_active' => true,
            'image' => $image,
        ]);

        $response = $this->put('/products/'.$product->id, [
            'name' => 'Updated Product',
            'description' => 'Updated Description',
            'category_id' => $product->category_id,
            'price' => 200,
            'stock' => 20,
            'is_active' => true,
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'description' => 'Updated Description',
            'category_id' => $product->category_id,
            'price' => 200,
            'stock' => 20,
            'is_active' => true,
        ]);
    }
   public function test_admin_can_update_product_image(): void
{
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);
    $category = Category::factory()->create();
    Storage::fake('public');

    $oldImage = UploadedFile::fake()->create(
        'old-product.jpg',
        100,
        'image/jpeg'
    );

    $oldImagePath = $oldImage->store('products', 'public');

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'image' => $oldImagePath,
    ]);
    Storage::disk('public')->assertExists($oldImagePath);


    $newImage = UploadedFile::fake()->create(
        'new-product.jpg',
        100,
        'image/jpeg'
    );
    $response = $this->put('/products/'.$product->id, [
        'name' => 'Updated Product',
        'description' => 'Updated Description',
        'category_id' => $product->category_id,
        'price' => 200,
        'stock' => 20,
        'is_active' => true,
        'image' => $newImage,
    ]);
    $product->refresh();
    $response->assertRedirect('/products');
    $this->assertNotEquals($oldImagePath, $product->image);
    Storage::disk('public')->assertExists($product->image);
    Storage::disk('public')->assertMissing($oldImagePath);
}
    public function test_normal_user_cannot_update_a_product(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create();
        $product = Product::factory()->create(
            [
                'name' => 'Product 1',
                'description' => 'Description 1',
                'category_id' => $category->id,
                'price' => 100,
                'stock' => 10,
                'is_active' => true,
            ]
        );

        $response = $this->put('/products/'.$product->id, [
            'name' => 'Updated Product',
            'description' => 'Updated Description',
            'category_id' => $product->category_id,
            'price' => 200,
            'stock' => 20,
            'is_active' => true,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => 100,
        ]);
    }

}
