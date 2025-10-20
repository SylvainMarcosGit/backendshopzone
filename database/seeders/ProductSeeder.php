<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use App\Models\Shop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shops = Shop::all();
        $categories = Category::all();
        
        if ($shops->isEmpty() || $categories->isEmpty()) {
            return;
        }
        
        // Create sample products for TechStore shop
        $techStore = Shop::where('name', 'TechStore')->first();
        
        if ($techStore) {
            $electronicsCategory = Category::where('name', 'Électronique')->first();
            
            if ($electronicsCategory) {
                // Create Smartphone Galaxy Pro
                $product = Product::create([
                    'shop_id' => $techStore->id,
                    'category_id' => $electronicsCategory->id,
                    'name' => 'Smartphone Galaxy Pro',
                    'slug' => 'smartphone-galaxy-pro',
                    'description' => 'Le tout dernier smartphone Galaxy Pro avec une batterie longue durée, un appareil photo de 108MP et un écran AMOLED 120Hz. Ce téléphone est parfait pour les professionnels comme pour les amateurs de technologie, offrant des performances exceptionnelles dans un design élégant et compact.',
                    'price' => 599.99,
                    'discount' => 10,
                    'stock' => 50,
                    'is_active' => true,
                    'is_new' => true,
                    'is_promotion' => false,
                ]);
                
                // Add product images
                $images = [
                    'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?q=80&w=2574&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1598327105666-5b89351aff97?q=80&w=2027&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1565849904461-04a58ad377e0?q=80&w=1936&auto=format&fit=crop',
                ];
                
                foreach ($images as $index => $image) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $image,
                        'is_primary' => $index === 0,
                        'order' => $index + 1,
                    ]);
                }
                
                // Add product specifications
                $specifications = [
                    ['name' => 'Écran', 'value' => '6.7 pouces AMOLED 120Hz'],
                    ['name' => 'Processeur', 'value' => 'Octa-core 2.9GHz'],
                    ['name' => 'RAM', 'value' => '8GB'],
                    ['name' => 'Stockage', 'value' => '256GB'],
                    ['name' => 'Batterie', 'value' => '5000mAh'],
                    ['name' => 'Caméra', 'value' => '108MP + 12MP + 10MP'],
                    ['name' => 'Système', 'value' => 'Android 12'],
                ];
                
                foreach ($specifications as $spec) {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'name' => $spec['name'],
                        'value' => $spec['value'],
                    ]);
                }
                
                // Create additional products for TechStore
                $products = [
                    [
                        'name' => 'Écouteurs sans fil',
                        'price' => 129.99,
                        'discount' => 15,
                        'image' => 'https://images.unsplash.com/photo-1572569511254-d8f925fe2cbb?q=80&w=1978&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Tablette Ultra',
                        'price' => 349.99,
                        'discount' => null,
                        'image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?q=80&w=2063&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Montre connectée',
                        'price' => 199.99,
                        'discount' => null,
                        'is_new' => true,
                        'image' => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?q=80&w=2072&auto=format&fit=crop',
                    ],
                ];
                
                foreach ($products as $productData) {
                    $newProduct = Product::create([
                        'shop_id' => $techStore->id,
                        'category_id' => $electronicsCategory->id,
                        'name' => $productData['name'],
                        'slug' => Str::slug($productData['name']),
                        'description' => fake()->paragraphs(3, true),
                        'price' => $productData['price'],
                        'discount' => $productData['discount'] ?? null,
                        'stock' => fake()->numberBetween(10, 100),
                        'is_active' => true,
                        'is_new' => $productData['is_new'] ?? false,
                        'is_promotion' => $productData['discount'] !== null,
                    ]);
                    
                    // Add primary image
                    ProductImage::create([
                        'product_id' => $newProduct->id,
                        'image' => $productData['image'],
                        'is_primary' => true,
                        'order' => 1,
                    ]);
                    
                    // Add random specifications
                    for ($i = 0; $i < 5; $i++) {
                        ProductSpecification::factory()->create([
                            'product_id' => $newProduct->id,
                        ]);
                    }
                }
            }
        }
        
        // Create random products for all shops
        foreach ($shops as $shop) {
            // Create between 5 and 15 products per shop
            $productsCount = rand(5, 15);
            
            for ($i = 0; $i < $productsCount; $i++) {
                $category = $categories->random();
                
                $product = Product::create([
                    'shop_id' => $shop->id,
                    'category_id' => $category->id,
                    'name' => ucfirst(fake()->words(rand(2, 4), true)),
                    'slug' => Str::slug(fake()->words(rand(2, 4), true)),
                    'description' => fake()->paragraphs(rand(2, 4), true),
                    'price' => fake()->randomFloat(2, 10, 1000),
                    'discount' => fake()->boolean(30) ? fake()->numberBetween(5, 50) : null,
                    'stock' => fake()->numberBetween(0, 100),
                    'is_active' => fake()->boolean(90),
                    'is_new' => fake()->boolean(20),
                    'is_promotion' => fake()->boolean(30),
                ]);
                
                // Add between 1 and 5 images per product
                $imagesCount = rand(1, 5);
                
                for ($j = 0; $j < $imagesCount; $j++) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => 'https://source.unsplash.com/random/800x600/?product',
                        'is_primary' => $j === 0,
                        'order' => $j + 1,
                    ]);
                }
                
                // Add between 3 and 7 specifications per product
                $specificationsCount = rand(3, 7);
                
                for ($j = 0; $j < $specificationsCount; $j++) {
                    ProductSpecification::factory()->create([
                        'product_id' => $product->id,
                    ]);
                }
            }
        }
    }
}
