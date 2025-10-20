<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a shop for the merchant user from UserSeeder
        $merchant = User::where('email', 'merchant@example.com')->first();
        
        if ($merchant) {
            Shop::create([
                'user_id' => $merchant->id,
                'name' => 'TechStore',
                'slug' => 'techstore',
                'description' => 'Spécialiste des produits technologiques de dernière génération.',
                'banner' => 'https://source.unsplash.com/random/1200x400/?tech',
                'avatar' => 'https://source.unsplash.com/random/200x200/?logo',
                'location' => 'Paris, France',
                'is_active' => true,
            ]);
        }
        
        // Create shops for merchants
        $merchants = User::where('role', 'merchant')->where('email', '!=', 'merchant@example.com')->get();
        
        foreach ($merchants as $merchant) {
            $name = fake()->company();
            
            Shop::create([
                'user_id' => $merchant->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => fake()->paragraph(),
                'banner' => 'https://source.unsplash.com/random/1200x400/?shop',
                'avatar' => 'https://source.unsplash.com/random/200x200/?logo',
                'location' => fake()->city() . ', ' . fake()->country(),
                'is_active' => true,
            ]);
        }
        
        // Create additional random shops with new merchant users
        Shop::factory(5)->create();
    }
}
