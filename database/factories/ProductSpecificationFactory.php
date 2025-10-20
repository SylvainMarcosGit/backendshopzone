<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductSpecification>
 */
class ProductSpecificationFactory extends Factory
{
    private static $specs = [
        'Écran' => ['6.1 pouces', '6.7 pouces AMOLED', '5.5 pouces LCD', '6.5 pouces IPS'],
        'Processeur' => ['Octa-core 2.9GHz', 'Hexa-core 2.5GHz', 'Quad-core 2.0GHz'],
        'RAM' => ['4GB', '8GB', '12GB', '16GB'],
        'Stockage' => ['64GB', '128GB', '256GB', '512GB', '1TB'],
        'Batterie' => ['3000mAh', '4000mAh', '5000mAh'],
        'Caméra' => ['12MP', '48MP + 12MP', '108MP + 12MP + 10MP'],
        'Système' => ['Android 11', 'Android 12', 'Android 13', 'iOS 15', 'iOS 16'],
        'Matériaux' => ['Bois', 'Métal', 'Plastique', 'Verre', 'Céramique'],
        'Dimensions' => ['10 x 15 cm', '20 x 30 cm', '50 x 70 cm'],
        'Poids' => ['100g', '200g', '500g', '1kg', '2kg'],
        'Couleur' => ['Noir', 'Blanc', 'Rouge', 'Bleu', 'Vert'],
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = array_rand(self::$specs);
        $values = self::$specs[$name];
        
        return [
            'product_id' => Product::factory(),
            'name' => $name,
            'value' => $values[array_rand($values)],
        ];
    }
}
