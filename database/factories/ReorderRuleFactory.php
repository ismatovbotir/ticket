<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Product;
use App\Models\ReorderRule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReorderRule>
 */
class ReorderRuleFactory extends Factory
{
    public function definition(): array
    {
        $min = fake()->randomFloat(3, 5, 20);

        return [
            'location_id' => Location::factory(),
            'product_id' => Product::factory(),
            'min_quantity' => $min,
            'max_quantity' => $min + fake()->randomFloat(3, 10, 50),
            'created_by' => User::factory()->admin(),
        ];
    }
}
