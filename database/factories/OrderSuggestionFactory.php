<?php

namespace Database\Factories;

use App\Enums\SuggestionBasis;
use App\Models\Location;
use App\Models\OrderSuggestion;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderSuggestion>
 */
class OrderSuggestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'location_id' => Location::factory(),
            'product_id' => Product::factory(),
            'suggested_quantity' => fake()->randomFloat(3, 0, 100),
            'basis' => SuggestionBasis::Threshold,
            'current_stock_snapshot' => fake()->randomFloat(3, 0, 50),
            'avg_daily_sales' => null,
            'computed_at' => now(),
        ];
    }
}
