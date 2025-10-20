<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shop>
 */
class ShopFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->company();
        
        return [
            'user_id' => User::factory()->create(['role' => 'merchant'])->id,
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'banner' => 'https://source.unsplash.com/random/1200x400/?shop',
            'avatar' => 'https://source.unsplash.com/random/200x200/?logo',
            'location' => fake()->city() . ', ' . fake()->country(),
            'is_active' => true,
        ];
    }
}
