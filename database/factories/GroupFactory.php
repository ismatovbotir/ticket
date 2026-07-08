<?php

namespace Database\Factories;

use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Group>
 */
class GroupFactory extends Factory
{
    public function definition(): array
    {
        return [
            'one_c_id' => fake()->unique()->numerify('GRP-####'),
            'name' => fake()->word(),
        ];
    }
}
