<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory;<\App\Models\Model>
 */
class CartItemsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
        $random_id = ProductVariant::all()->random()->variant_id;
        $sku = ProductVariant::where('product_id',$random_id)->value("variant_id");
        return [
            'user_id' => User::all()->random()->id,
            'product_id' => Product::all()->random()->product_id,
            'variant_id'=> $random_id,
            'sku'=> $sku,
            'quantity'=> fake()->numberBetween(1, 3),
        ];
    }
}
