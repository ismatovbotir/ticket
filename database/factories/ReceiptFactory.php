<?php

namespace Database\Factories;

use App\Models\Pos;
use App\Models\Receipt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Receipt>
 */
class ReceiptFactory extends Factory
{
    public function definition(): array
    {
        $soldAt = fake()->dateTimeBetween('-30 days', 'now');
        $pos = Pos::factory()->create();

        return [
            'location_id' => $pos->location_id,
            'pos_id' => $pos->id,
            'external_receipt_no' => fake()->unique()->bothify('RCPT-######'),
            'total_amount' => fake()->randomFloat(2, 5, 1000),
            'sold_at' => $soldAt,
            'received_at' => $soldAt,
            'raw_payload' => null,
        ];
    }
}
