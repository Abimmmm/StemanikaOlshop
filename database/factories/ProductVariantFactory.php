<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::all()->random()->id,
            'name' => fake()->randomElement(['S', 'M', 'L', 'XL', 'XXL']),
            'sku' => fake()->unique()->bothify('?????-#####'),
            'stok' => fake()->numberBetween(1, 10),
            'price' => fake()->numberBetween(25000, 100000)
        ];
    }
}
