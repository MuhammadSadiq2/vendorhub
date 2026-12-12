<?php

namespace Tests\Feature\Api\products;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Log;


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

    public function test_admin_can_create_product_with_image(): void
        {
            Storage::fake('public');
            $image = UploadedFile::fake()->create(
                'product.jpg',
                100,
                'image/jpeg'
        );
            $category = Category::factory()->create();
            $admin = User::factory()->create(['role' => 'admin']);
            Sanctum::actingAs($admin);
            $response = $this->postJson('/api/products', [
                'name' => 'Test Product',
                'description' => 'Test Product Description',
                'price' => 100,
                'stock' => 10,
                'is_active' => true,
                'category_id' => $category->id,
                'image' => $image,
            ]);
            $response->assertCreated();
            $imagePath = 'products/' . $image->hashName();
            $this->assertDatabaseHas('products', [
                'name' => 'Test Product',
                'description' => 'Test Product Description',
                'price' => 100,
                'stock' => 10,
                'category_id' => $category->id,
                'image' => $imagePath,
                'slug' => 'test-product',
                'is_active' => true,
            ]);
            $response->assertJsonPath('data.description', 'Test Product Description');
            $response->assertJsonPath('data.price', 100);
            $response->assertJsonPath('data.stock', 10);
            $response->assertJsonPath('data.is_active', true);
            $response->assertJsonPath('data.category.id', $category->id);
            $response->assertJsonPath('data.image', $imagePath);
            Storage::disk('public')->assertExists($imagePath);
        }

        public function test_admin_can_create_product_without_optional_fields(): void
        {
            $category = Category::factory()->create();
            $admin = User::factory()->create(['role' => 'admin']);
            Sanctum::actingAs($admin);
            Storage::fake('public');
            $response = $this->postJson('/api/products', [
                'name' => 'Test Product',
                'price' => 100,
                'stock' => 10,
                'is_active' => true,
                'category_id' => $category->id,
            ]);
            $response->assertCreated();
            $this->assertDatabaseHas('products' , [
                'name' => 'Test Product',
                'description' => null,
                'price' => 100,
                'stock' => 10,
                'category_id' => $category->id,
                'image' => 'images/default-product.png',
                'slug' => 'test-product',
                'is_active' => true,
            ]);
            $response->assertJsonStructure([
                'data' => ['description'],
            ]);
            $response->assertJsonPath('data.image', 'images/default-product.png');
            Storage::disk('public')->assertDirectoryEmpty('products');
        }

        public function test_guest_cannot_create_product(): void
        {
            $category = Category::factory()->create();
            Storage::fake('public');
            $response = $this->postJson('/api/products', [
                'name' => 'Test Product',
                'description' => 'Test Product Description',
                'price' => 100,
                'stock' => 10,
                'is_active' => true,
                'category_id' => $category->id,
            ]);
            $response->assertUnauthorized();
            $this->assertDatabaseCount('products', 0);
            Storage::disk('public')->assertDirectoryEmpty('products');

        }

        public function test_normal_user_cannot_create_product(): void
        {
            $category = Category::factory()->create();
            $user = User::factory()->create();
            Sanctum::actingAs($user);
            Storage::fake('public');
            $response = $this->postJson('/api/products', [
                'name' => 'Test Product',
                'description' => 'Test Product Description',
                'price' => 100,
                'stock' => 10,
                'is_active' => true,
                'category_id' => $category->id,
            ]);
            $response->assertForbidden();
            $this->assertDatabaseCount('products', 0);
            Storage::disk('public')->assertDirectoryEmpty('products');
        }

        public function test_product_creation_fails_with_invalid_data(): void
        {
            $admin = User::factory()->create(['role' => 'admin']);
            Sanctum::actingAs($admin);
            Storage::fake('public');
            $response = $this->postJson('/api/products', [
                'name' => '',
                'description' => 'Test Product Description',
                'price' => -100,
                'stock' => -10,
                'is_active' => 'invalid',
                'category_id' => 99999,
            ]);
            $response->assertUnprocessable();
            $response->assertJsonValidationErrors([
                'name',
                'price',
                'stock',
                'is_active',
                'category_id',
            ]);
            Storage::disk('public')->assertDirectoryEmpty('products');
            $this->assertDatabaseCount('products', 0);
        }

        public function test_products_with_same_name_receive_unique_slugs(): void
        {
            $admin = User::factory()->create(['role' => 'admin']);
            Sanctum::actingAs($admin);
            Storage::fake('public');
            $category = Category::factory()->create();
            $product = Product::factory()->create([
                'name' => 'Test Product',
                'slug' => 'test-product',
            ]);
            $payload = [
                'name' => 'Test Product',
                'description' => 'Test Product Description',
                'price' => 100,
                'stock' => 10,
                'is_active' => true,
                'category_id' => $category->id,
            ];
            $response = $this->postJson('/api/products', $payload);
            
            $response->assertCreated();
            $this->assertDatabaseHas('products', [
                'name' => 'Test Product',
                'slug' => 'test-product-1',
            ]);
            $response->assertJsonPath('data.slug', 'test-product-1');
            $response = $this->postJson('/api/products', $payload);
            
            $response->assertCreated();
            $this->assertDatabaseHas('products', [
                'name' => 'Test Product',
                'slug' => 'test-product-2',
            ]);
            $response->assertJsonPath('data.slug', 'test-product-2');
            $this->assertDatabaseCount('products', 3);
            $this->assertDatabaseHas('products', [
                'id' => $product->id,
                'slug' => 'test-product',
            ]);
        }


        public function test_product_is_not_created_when_image_upload_fails(): void
        {
            $admin = User::factory()->create(['role' => 'admin']);
            Sanctum::actingAs($admin);

            $category = Category::factory()->create();
            $image = UploadedFile::fake()->create(
                'product.jpg',
                100,
                'image/jpeg'
                );

            $disk = Mockery::mock(FilesystemAdapter::class);
            $disk->shouldReceive('putFileAs')
                ->once()
                ->andReturn(false);

            Storage::shouldReceive('disk')
                ->with('public')
                ->once()
                ->andReturn($disk);

            $response = $this->postJson('/api/products', [
                    'name' => 'Test Product',
                    'description' => 'Test Product Description',
                    'price' => 100,
                    'stock' => 10,
                    'is_active' => true,
                    'category_id' => $category->id,
                    'image' => $image,
                ]);

            $response->assertStatus(500);
            $this->assertDatabaseCount('products', 0);

        }


        public function test_uploaded_image_is_deleted_when_product_creation_fails(): void
        {
            $admin = User::factory()->create(['role' => 'admin']);
            Sanctum::actingAs($admin);

            $category = Category::factory()->create();
            $image = UploadedFile::fake()->create(
                'product.jpg',
                100,
                'image/jpeg'
                );
            Storage::fake('public');

            $newImageWasStored = false;
                
            Product::creating(function (Product $product) use ($image, &$newImageWasStored) {
                $newImageWasStored =
                    $product->image === 'products/' . $image->hashName()
                    && Storage::disk('public')->exists($product->image);
                throw new \RuntimeException('Simulated product creation failure.');
            });

            $response = $this->postJson('/api/products', [
                    'name' => 'Test Product',
                    'description' => 'Test Product Description',
                    'price' => 100,
                    'stock' => 10,
                    'is_active' => true,
                    'category_id' => $category->id,
                    'image' => $image,
                ]);

            $response->assertStatus(500);
            $this->assertTrue($newImageWasStored);
            $this->assertDatabaseCount('products', 0);
            Storage::disk('public')->assertMissing('products/' . $image->hashName());

        }

        public function test_original_exception_is_preserved_when_image_cleanup_fails(): void
        {
            $admin = User::factory()->create(['role' => 'admin']);
            Sanctum::actingAs($admin);
            $image = UploadedFile::fake()->create(
                'product.jpg',
                100,
                'image/jpeg'
                );
            $imagePath = 'products/' . $image->hashName();
            $category = Category::factory()->create();

            $creationException = new \RuntimeException(
                'Simulated product creation failure.'
            );

            $deletionException = new \RuntimeException(
                'Simulated image deletion failure.'
            );

            $disk = Mockery::mock(FilesystemAdapter::class);
            $disk->shouldReceive('putFileAs')
                ->once()
                ->andReturn($imagePath);

            $disk->shouldReceive('delete')
                ->with($imagePath)
                ->once()
                ->andThrow($deletionException);

            Storage::shouldReceive('disk')
                ->with('public')
                ->twice()
                ->andReturn($disk);


            Product::creating(function() use($creationException){
                throw $creationException;
            });

            Log::spy();
            $this->withoutExceptionHandling();

            $caughtException = null;

            try{
                $this->postJson("/api/products",[
                    'name' => 'Test Product',
                    'description' => 'Test Product Description',
                    'price' => 100,
                    'stock' => 10,
                    'is_active' => true,
                    'category_id' => $category->id,
                    'image' => $image,
                ]);
            }catch (\Throwable $e) {
                $caughtException = $e;
            }

            $this->assertSame($creationException, $caughtException);
            $this->assertDatabaseCount('products', 0);
            Log::shouldHaveReceived('error')
                ->with('Error deleting product image', [
                    'exception' => $deletionException,
                    'image_path' => $imagePath,
                ])
                ->once();
            
        }
        
}
