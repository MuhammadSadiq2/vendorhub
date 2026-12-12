<?php

namespace Tests\Feature\Categories;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;

class CategoryCreationTest extends TestCase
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
    public function test_admin_can_create_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        Storage::fake('public');
        $image = UploadedFile::fake()->create(
                'category.jpg',
                100,
                'image/jpeg'
        );

        $response = $this->post('/categories', [
            'name' => 'Electronics',
            'description' => 'Electronics category',
            'is_active' => true,
            'image' => $image
        ]);

        $category = Category::where('name', 'Electronics')->firstOrFail();

        $response->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', [
            'name' => 'Electronics'
        ]);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_normal_user_cannot_create_category(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);
        $image = UploadedFile::fake()->create(
                'category.jpg',
                100,
                'image/jpeg'
        );

        $response = $this->post('/categories', [
            'name' => 'Electronics',
            'description' => 'Electronics category',
            'is_active' => true,
            'image' => $image
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('categories', [
            'name' => 'Electronics'
        ]);
    }

    public function test_admin_cannot_create_category_without_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $image = UploadedFile::fake()->create(
                'category.jpg',
                100,
                'image/jpeg'
        );

        $response = $this->post('/categories', [
            'name' => '',
            'description' => 'Electronics category',
            'is_active' => true,
            'image' => $image
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('categories',0);
    }
}
