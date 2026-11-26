<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_date' => fake()->dateTimeThisCentury(),
            'users_id' => User::all()->random()->id,
            'order_status' => fake()->randomElement(["Di Perjalanan", "Sudah Selesai"]),
            'track' => fake()->city(),
            'comments' => fake()->paragraph(),
            'shipper' => "JNE",
            'shipping_price' => fake()->numberBetween(10, 50) * 1000,
            'total_price' => fake()->numberBetween(35000, 300000),
            'payment_status' => fake()->randomElement(["Belum Bayar","Sudah Bayar"]),
            'provider' => fake()->randomElement(["Dana","OVO","Cash On Delivery"]),
        ];
    }
}
