<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->words(rand(2, 5), true);
        $price = fake()->randomFloat(2, 5, 1000);
        $discount = fake()->boolean(30) ? fake()->numberBetween(5, 50) : null;
        
        return [
            'shop_id' => Shop::factory(),
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => fake()->paragraphs(rand(2, 5), true),
            'price' => $price,
            'discount' => $discount,
            'stock' => fake()->numberBetween(0, 100),
            'is_active' => fake()->boolean(80),
            'is_new' => fake()->boolean(20),
            'is_promotion' => $discount !== null,
        ];
    }

    /**
     * Indicate that the product is new.
     */
    public function isNew(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_new' => true,
        ]);
    }

    /**
     * Indicate that the product is on promotion.
     */
    public function promotion(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_promotion' => true,
            'discount' => fake()->numberBetween(5, 50),
        ]);
    }
}
