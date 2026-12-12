<?php

namespace Tests\Feature\Products;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductDeletionTest extends TestCase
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

    public function test_admin_can_delete_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $product = Product::factory()->create();
        Storage::fake('public');
        $response = $this->delete("/products/{$product->id}");
        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
    public function test_normal_user_cannot_delete_product(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $product = Product::factory()->create();
        $response = $this->delete("/products/{$product->id}");
        $response->assertForbidden();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);
    }

    public function test_deleting_product_removes_its_image(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
            'photo.jpg',
            100,
            'image/jpeg'
        );
        $imagePath = $image->store('products', 'public');
        $product = Product::factory()->create([
            'image' => $imagePath,
        ]);
        Storage::disk('public')->assertExists($imagePath);

        $response = $this->delete("/products/{$product->id}");


        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
        Storage::disk('public')->assertMissing($imagePath);
    }
}
