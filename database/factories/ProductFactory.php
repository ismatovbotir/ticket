<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'one_c_id' => fake()->unique()->numerify('1C-########'),
            'sku' => fake()->unique()->bothify('SKU-#####'),
            'name' => fake()->words(3, true),
            'unit' => fake()->randomElement(['pcs', 'kg', 'box']),
            'price' => fake()->randomFloat(2, 1, 500),
            'is_active' => true,
            'synced_at' => now(),
        ];
    }
}
