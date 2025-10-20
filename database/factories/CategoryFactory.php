<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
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
        $name = fake()->unique()->words(rand(1, 2), true);
        
        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'image' => 'https://source.unsplash.com/random/300x300/?'.str_replace(' ', '-', $name),
            'color' => fake()->randomElement(['red', 'green', 'blue', 'purple', 'orange', 'yellow', 'pink']),
            'is_active' => true,
        ];
    }
}
