<?php

namespace Tests\Feature\Categories;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;


class CategoryUpdateTest extends TestCase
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

    public function test_admin_can_update_category(): void
    {
        $user = User::factory()->create([
            'role' => 'admin'
        ]);
        $this->actingAs($user);
        $category = Category::factory()->create();
        $newCategoryName = 'Updated Category';
        $categorySlug = Str::slug($newCategoryName);

        $response = $this->put("/categories/{$category->id}", [
            'name' => $newCategoryName,
            'slug' => $categorySlug,
            'description' => 'Updated Description',
            'is_active' => false,
        ]);

        $category->refresh();
        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
            'slug' => $categorySlug,
            'description' => 'Updated Description',
            'is_active' => false,
        ]);
    }

    public function test_normal_user_cannot_update_category(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $category = Category::factory()->create();

        $response = $this->put("/categories/{$category->id}", [
            'name' => 'Computers',
            'description' => 'Updated Description',
            'is_active' => false,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
            'name' => 'Computers',
            'description' => 'Updated Description',
            'is_active' => false,
        ]);
    }
    
}
