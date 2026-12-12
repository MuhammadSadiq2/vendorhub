<?php

namespace Tests\Feature\Api\products;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use Laravel\Sanctum\Sanctum;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\FilesystemAdapter;
use Mockery;
use Illuminate\Support\Facades\Log;


class ProductDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_product(): void
    {
        
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
            'product.jpg',
            100,
            'image/jpeg'
        );
        $imagePath = $image->store('products','public');

        $product = Product::factory()->create([
            'image' => $imagePath
        ]);
        Storage::disk('public')->assertExists($imagePath);  

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Product deleted successfully',
        ]);
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
        Storage::disk('public')->assertMissing($imagePath);

    }

    public function test_deleting_product_does_not_delete_default_image(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        Storage::fake('public');
        $image = 'images/default-product.png';
        Storage::disk('public')->put($image,'');

        $product = Product::factory()->create(
            ['image' => $image]
        );

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
        Storage::disk('public')->assertExists($image);
    }

    public function test_guest_cannot_delete_product(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'image.jpg',
                100,
                'image/jpeg'
        ); 
        $imagePath = $image->store('products','public');
        $product = Product::factory()->create([
            'image' => $imagePath
        ]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertUnauthorized();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'image' => $imagePath
        ]);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_normal_user_cannot_delete_product(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'image.jpg',
                100,
                'image/jpeg'
        ); 
        $imagePath = $image->store('products','public');
        $product = Product::factory()->create([
            'image' => $imagePath
        ]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertForbidden();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'image' => $imagePath
        ]);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_deleting_nonexistent_product_returns_not_found(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $response = $this->deleteJson("/api/products/999999");

        $response->assertNotFound();
    }

    public function test_product_is_deleted_even_when_image_deletion_fails(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $imagePath = 'products/test.jpg';
        $product = Product::factory()->create([
            'image' => $imagePath
        ]);

        
        $disk = Mockery::mock(FilesystemAdapter::class);

        $disk->shouldReceive('delete')
            ->with($imagePath)
            ->once()
            ->andReturn(false);

        Storage::shouldReceive('disk')
            ->with('public')
            ->once()
            ->andReturn($disk);

        Log::spy();

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
        Log::shouldHaveReceived('warning')
            ->with('Product image not deleted', [
                'image_path' => $imagePath,
            ])
            ->once();
        
    }

    public function test_product_is_deleted_even_when_image_deletion_throws_exception(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $imagePath = 'products/test.jpg';
        $product = Product::factory()->create([
            'image' => $imagePath
        ]);

        $exception = new \RuntimeException('Simulated image deletion failure.');

        $disk = Mockery::mock(FilesystemAdapter::class);

        $disk->shouldReceive('delete')
            ->with($imagePath)
            ->once()
            ->andThrow($exception);

        Storage::shouldReceive('disk')
            ->with('public')
            ->once()
            ->andReturn($disk);

        Log::spy();

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
        Log::shouldHaveReceived('error')
            ->with('Error deleting product image', [
                'exception' => $exception,
                'image_path' => $imagePath,
            ])
            ->once();
    }

}
