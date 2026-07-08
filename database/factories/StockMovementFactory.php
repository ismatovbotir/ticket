<?php

namespace Database\Factories;

use App\Enums\StockMovementReason;
use App\Models\Location;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'location_id' => Location::factory(),
            'product_id' => Product::factory(),
            'quantity_delta' => fake()->randomFloat(3, -50, 50),
            'reason' => fake()->randomElement(StockMovementReason::cases()),
            'created_by' => null,
        ];
    }
}
