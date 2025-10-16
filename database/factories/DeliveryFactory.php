<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Delivery>
 */
class DeliveryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'address' => $this->faker->address(),
            'status' => $this->faker->randomElement(['pending', 'delivered', 'cancelled']),
            'delivery_date' => $this->faker->date(),
        ];
    }
}
