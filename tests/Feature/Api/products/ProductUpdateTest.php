<?php

namespace Tests\Feature\Api\products;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Category;
use App\Models\User;
use App\Models\Product;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;




class ProductUpdateTest extends TestCase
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

    public function test_admin_can_update_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Original Name',
            'slug' => 'original-name',
            'description' => 'Original Description',
            'price' => 100,
            'stock' => 10,
            'category_id' => $category1->id,
            'is_active' => true,
        ]);
        
        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Name',
            'slug' => 'updated-name',
            'description' => 'Updated Description',
            'price' => 200,
            'stock' => 20,
            'category_id' => $category2->id,
            'is_active' => true,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $product->id,
            'name' => 'Updated Name',
            'slug' => 'updated-name',
            'description' => 'Updated Description',
            'price' => 200,
            'stock' => 20,
            'is_active' => true,
        ]);
        $response->assertJsonPath('data.category.id', $category2->id);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Name',
            'slug' => 'updated-name',
            'description' => 'Updated Description',
            'price' => 200,
            'stock' => 20,
            'category_id' => $category2->id,
            'is_active' => true,
        ]);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_admin_can_replace_product_image(): void
    {

        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        Storage::fake('public');
        $category = Category::factory()->create();
        $oldImage = UploadedFile::fake()->create(
                'old-image.jpg',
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
                'new-image.jpg',
                100,
                'image/jpeg'
        );
        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Name',
            'price' => 200,
            'stock' => 20,
            'category_id' => $category->id,
            'is_active' => true,
            'image' => $newImage,
        ]);
        $newImagePath = 'products/' . $newImage->hashName();

        $response->assertOk();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'image' => $newImagePath,
        ]);
        $response->assertJsonPath('data.image', $newImagePath);
        Storage::disk('public')->assertExists($newImagePath);
        Storage::disk('public')->assertMissing($oldImagePath);
    }

    public function test_admin_can_update_product_without_replacing_image(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $category = Category::factory()->create();
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'image.jpg',
                100,
                'image/jpeg'
            );
        $imagePath = $image->store('products', 'public');
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'image' => $imagePath,
            'price' => 100,
        ]);

        Storage::disk('public')->assertExists($imagePath);
        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Name',
            'price' => 200,
            'stock' => 20,
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        $response->assertOk();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => 200,
            'image' => $imagePath,
        ]);
        $response->assertJsonPath('data.image', $imagePath);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_admin_can_update_product_with_null_image(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $category = Category::factory()->create();
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'image.jpg',
                100,
                'image/jpeg'
            );
        $imagePath = $image->store('products', 'public');
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'image' => $imagePath,
            'price' => 100,
        ]);
        Storage::disk('public')->assertExists($imagePath);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Name',
            'price' => 200,
            'stock' => 20,
            'category_id' => $category->id,
            'is_active' => true,
            'image' => null,
        ]);
        $response->assertOk();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'image' => $imagePath,
            'price' => 200,
        ]);
        $response->assertJsonPath('data.image', $imagePath);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_guest_cannot_update_product(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Name',
            'price' => 200,
            'stock' => 20,
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $response->assertUnauthorized();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
            'category_id' => $product->category_id,
            'is_active' => $product->is_active,
        ]);
    }

    public function test_normal_user_cannot_update_product(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Name',
            'price' => 200,
            'stock' => 20,
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        $response->assertForbidden();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
            'category_id' => $product->category_id,
            'is_active' => $product->is_active,
        ]);
    }

    public function test_admin_cannot_update_product_with_invalid_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => '',
            'price' => '-100',
            'stock' => '-5',
            'category_id' => 99999,
            'is_active' => 'invalid',
        ]);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'name', 'price', 'stock', 'category_id', 'is_active'
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
            'category_id' => $product->category_id,
            'is_active' => $product->is_active,
        ]);
    }

    public function test_slug_remains_unchanged_when_product_name_is_unchanged(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Test Product',
            'slug' => 'test-product',
            'price' => 100,
        ]);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => $product->name,
            'price' => 200,
            'stock' => 20,
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        $response->assertOk();
        $response->assertJsonPath('data.slug', $product->slug);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => 200,
            'name' => 'Test Product',
            'slug' => $product->slug,
        ]);
    }

    public function test_generates_unique_slug_when_updated_name_already_exists(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $category = Category::factory()->create();
        $product1 = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Laptop',
            'slug' => 'laptop',
            'price' => 100,
        ]);

        $product2 = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Phone',
            'slug' => 'phone',
            'price' => 200,
        ]);

        $response = $this->putJson("/api/products/{$product2->id}", [
            'name' => 'Laptop',
            'price' => 300,
            'stock' => 30,
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        $response->assertOk();
        $response->assertJsonPath('data.slug', 'laptop-1');
        $this->assertDatabaseHas('products', [
            'id' => $product2->id,
            'price' => 300,
            'name' => 'Laptop',
            'slug' => 'laptop-1',
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product1->id,
            'name' => 'Laptop',
            'slug' => 'laptop',
        ]);
    }

    public function test_uploaded_image_is_deleted_when_product_update_fails(): void
        {
            $admin = User::factory()->create(['role' => 'admin']);
            Sanctum::actingAs($admin);

            $category = Category::factory()->create();
            $oldImage = UploadedFile::fake()->create(
                'oldImage.jpg',
                100,
                'image/jpeg'
                );
            Storage::fake('public');
            $oldImagePath = $oldImage->store('products', 'public');

            $newImage = UploadedFile::fake()->create(
                'newImage.jpg',
                100,
                'image/jpeg'
                );
            $product = Product::factory()->create([
                'name' => 'Test Product',
                'description' => 'Test Product Description',
                'price' => 100,
                'stock' => 10,
                'is_active' => true,
                'category_id' => $category->id,
                'image' => $oldImagePath,
            ]);

            $newImageWasStored = false;
            Product::updating(function (Product $product) use (&$newImageWasStored, $newImage) {
                $newImageWasStored =
                    $product->image === 'products/' . $newImage->hashName()
                    && Storage::disk('public')->exists($product->image);

                throw new \RuntimeException('Simulated product update failure.');
            });
           

            $response = $this->putJson("/api/products/{$product->id}", [
                    'name' => 'Updated Product',
                    'description' => 'Updated Product Description',
                    'price' => 200,
                    'stock' => 20,
                    'is_active' => true,
                    'category_id' => $category->id,
                    'image' => $newImage,
                ]);

            $response->assertStatus(500);
            $this->assertDatabaseHas('products',[ 
                'id' => $product->id,
                'name' => 'Test Product',
                'description' => 'Test Product Description',
                'price' => 100,
                'stock' => 10,
                'is_active' => true,
                'category_id' => $category->id,
                'image' => $oldImagePath,
            ]);
            Storage::disk('public')->assertMissing('products/' . $newImage->hashName());
            Storage::disk('public')->assertExists($oldImagePath);
            $this->assertTrue($newImageWasStored);
        }
}
