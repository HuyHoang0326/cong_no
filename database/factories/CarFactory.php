<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\App;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => fake()->bothify('CAR###??'),
            'name' => fake()->word(),
            'brand_id' => \App\Models\CarBrand::inRandomOrder()->first()->id,
            'chassis_number' => fake()->uuid(),
            'engine_number' => fake()->uuid(),
            'payload' => rand(500, 3000),
            'supplier' => fake()->company(),
            'buy_price' => rand(100000, 500000),
            'buy_shipping_cost' => rand(1000, 10000),
            'buy_date' => fake()->date(),
            'stock_in_date' => fake()->date(),
            'warehouse_id' => rand(1, 5),
            'document_in_stock' => rand(0, 2),
            'sale_status' => rand(0, 1),
            'sale_date' => fake()->date(),
            'sale_price' => rand(120000, 600000),
            'sale_price_invoices' => rand(120000, 600000),
        ];
    }
}
