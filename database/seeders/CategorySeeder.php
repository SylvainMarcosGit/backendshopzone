<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Électronique',
                'description' => 'Produits électroniques et appareils technologiques',
                'image' => 'https://source.unsplash.com/random/300x300/?electronics',
                'color' => 'blue',
            ],
            [
                'name' => 'Mode',
                'description' => 'Vêtements, chaussures et accessoires de mode',
                'image' => 'https://source.unsplash.com/random/300x300/?fashion',
                'color' => 'pink',
            ],
            [
                'name' => 'Maison',
                'description' => 'Décoration, meubles et équipements pour la maison',
                'image' => 'https://source.unsplash.com/random/300x300/?home',
                'color' => 'green',
            ],
            [
                'name' => 'Beauté',
                'description' => 'Produits cosmétiques et de soins personnels',
                'image' => 'https://source.unsplash.com/random/300x300/?beauty',
                'color' => 'purple',
            ],
            [
                'name' => 'Sports',
                'description' => 'Équipements sportifs et vêtements de sport',
                'image' => 'https://source.unsplash.com/random/300x300/?sports',
                'color' => 'red',
            ],
            [
                'name' => 'Livres',
                'description' => 'Livres, magazines et publications',
                'image' => 'https://source.unsplash.com/random/300x300/?books',
                'color' => 'yellow',
            ],
            [
                'name' => 'Jouets',
                'description' => 'Jouets et jeux pour enfants et adultes',
                'image' => 'https://source.unsplash.com/random/300x300/?toys',
                'color' => 'orange',
            ],
            [
                'name' => 'Alimentation',
                'description' => 'Produits alimentaires et boissons',
                'image' => 'https://source.unsplash.com/random/300x300/?food',
                'color' => 'green',
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'image' => $category['image'],
                'color' => $category['color'],
                'is_active' => true,
            ]);
        }

        // Create additional random categories
        Category::factory(5)->create();
    }
}
