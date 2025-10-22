<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoryTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Électronique',
                'description' => 'Appareils électroniques et gadgets technologiques',
                'color' => '#3B82F6',
                'is_active' => true,
            ],
            [
                'name' => 'Mode & Vêtements',
                'description' => 'Vêtements, chaussures et accessoires de mode',
                'color' => '#EC4899',
                'is_active' => true,
            ],
            [
                'name' => 'Maison & Jardin',
                'description' => 'Articles pour la maison, décoration et jardinage',
                'color' => '#10B981',
                'is_active' => true,
            ],
            [
                'name' => 'Sports & Loisirs',
                'description' => 'Équipements sportifs et articles de loisirs',
                'color' => '#F59E0B',
                'is_active' => true,
            ],
            [
                'name' => 'Livres & Médias',
                'description' => 'Livres, films, musique et médias numériques',
                'color' => '#8B5CF6',
                'is_active' => true,
            ],
            [
                'name' => 'Beauté & Santé',
                'description' => 'Produits de beauté, soins et santé',
                'color' => '#EF4444',
                'is_active' => true,
            ],
            [
                'name' => 'Automobile',
                'description' => 'Pièces auto, accessoires et équipements automobiles',
                'color' => '#6B7280',
                'is_active' => true,
            ],
            [
                'name' => 'Alimentation',
                'description' => 'Produits alimentaires et boissons',
                'color' => '#84CC16',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::updateOrCreate(
                ['name' => $categoryData['name']],
                $categoryData
            );
        }
    }
}
