<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Location;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'source_location_id' => Location::factory()->warehouse(),
            'destination_location_id' => Location::factory(),
            'status' => OrderStatus::PendingApproval,
            'created_by' => User::factory()->operator(),
            'is_auto_suggested' => false,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Approved,
            'approved_by' => User::factory()->admin(),
            'approved_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Rejected,
            'approved_by' => User::factory()->admin(),
            'approved_at' => now(),
            'rejected_reason' => fake()->sentence(),
        ]);
    }

    public function fulfilled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Fulfilled,
            'approved_by' => User::factory()->admin(),
            'approved_at' => now(),
            'fulfilled_by' => User::factory()->admin(),
            'fulfilled_at' => now(),
        ]);
    }
}
