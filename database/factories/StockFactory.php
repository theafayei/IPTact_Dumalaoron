<?php

namespace Database\Factories;

use App\Models\Delivery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Stock>
 */
class StockFactory extends Factory
{

    public function definition(): array
    {
        return [
            'delivery_id' => Delivery::factory(),
            'item_name' => $this->faker->word(),
            'quantity' => $this->faker->numberBetween(1, 50),
            'unit' => $this->faker->randomElement(['pcs', 'boxes', 'kg']),
        ];
    }
}
