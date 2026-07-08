<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Pos;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Pos>
 */
class PosFactory extends Factory
{
    public function definition(): array
    {
        return [
            'location_id' => Location::factory(),
            'name' => 'Register '.fake()->numberBetween(1, 9),
            'code' => 'POS-'.strtoupper(Str::random(6)),
            'api_token_hash' => null,
            'is_active' => true,
        ];
    }
}
