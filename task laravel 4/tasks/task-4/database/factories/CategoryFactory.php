<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        $existingParentId = Category::inRandomOrder()->value('id');
        return [
            'name' => $this->faker->unique()->words(2, true),
            'parent_id' => $existingParentId && $this->faker->boolean(60)
                ? $existingParentId
                : null,
        ];
    }
}
