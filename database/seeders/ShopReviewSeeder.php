<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\ShopReview;
use App\Models\User;
use Illuminate\Database\Seeder;

class ShopReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shops = Shop::all();
        $customers = User::where('role', 'customer')->get();
        
        if ($shops->isEmpty() || $customers->isEmpty()) {
            return;
        }
        
        foreach ($shops as $shop) {
            // Generate between 5 and 20 reviews per shop
            $reviewsCount = rand(5, 20);
            
            for ($i = 0; $i < $reviewsCount; $i++) {
                $customer = $customers->random();
                
                ShopReview::create([
                    'shop_id' => $shop->id,
                    'user_id' => $customer->id,
                    'rating' => fake()->numberBetween(3, 5), // Mostly positive reviews
                    'comment' => fake()->boolean(80) ? fake()->paragraph() : null,
                ]);
            }
        }
    }
}
