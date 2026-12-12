<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $word = $this->faker->word();
        return [
            'name' => $word,
            'slug' => Str::slug($word) . '-' . $this->faker->unique()->randomNumber(),
            'description' => null,
            'is_active' => $this->faker->boolean(),
            'image' => 'images/default-category.png'
        ];
    }
}
