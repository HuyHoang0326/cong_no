<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class DebtFactory extends Factory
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
            'customer_id' => \App\Models\Customer::inRandomOrder()->first()->id,
            'debt_amount' => rand(1000, 50000),
            'debt_date' => fake()->date(),
            'debt_due_date' => fake()->date(),
            'payment_date' => fake()->date(),
            'status' => rand(0, 1),
        ];
    }
}
