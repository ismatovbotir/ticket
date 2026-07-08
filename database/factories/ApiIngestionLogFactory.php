<?php

namespace Database\Factories;

use App\Enums\IngestionSource;
use App\Enums\IngestionStatus;
use App\Models\ApiIngestionLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ApiIngestionLog>
 */
class ApiIngestionLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'source' => fake()->randomElement(IngestionSource::cases()),
            'location_id' => null,
            'payload' => [],
            'status' => IngestionStatus::Received,
        ];
    }
}
