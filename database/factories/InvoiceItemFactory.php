<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class InvoiceItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'invoices_id' => \App\Models\Invoice::inRandomOrder()->first()->id,
            'product_type' => rand(0, 1) ? 'car' : 'part',
            'product_id' => 1,
            'quantity' => rand(1, 5),
            'unit_price' => rand(1000, 10000),
            'sale_price_invoices' => rand(5000, 20000),
            'sale_price' => rand(5000, 20000),
        ];
    }
}
