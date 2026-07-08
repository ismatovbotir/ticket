<?php

namespace Database\Factories;

use App\Enums\LocationType;
use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company().' Shop',
            'code' => 'SHOP-'.strtoupper(Str::random(6)),
            'one_c_id' => '1C-LOC-'.strtoupper(Str::random(8)),
            'type' => LocationType::Shop,
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'is_active' => true,
        ];
    }

    public function warehouse(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Central Warehouse',
            'code' => 'WH-'.strtoupper(Str::random(6)),
            'type' => LocationType::Warehouse,
        ]);
    }
}
