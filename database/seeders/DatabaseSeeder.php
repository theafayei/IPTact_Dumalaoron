<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Stock;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
       Customer::factory(5)
        ->has(Delivery::factory()
            ->count(2)
            ->has(Stock::factory()->count(3))
        )
        ->create();
    }
}
