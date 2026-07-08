<?php

namespace Tests\Feature\Api;

use App\Jobs\ProcessReceiptIngestion;
use App\Models\Location;
use App\Models\Pos;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ReceiptIngestionTest extends TestCase
{
    use RefreshDatabase;

    protected function posWithToken(): array
    {
        $shop = Location::factory()->create();
        $pos = Pos::factory()->create(['location_id' => $shop->id]);
        $token = $pos->issueApiToken();

        return [$pos, $token];
    }

    public function test_valid_token_accepts_and_queues_the_receipt(): void
    {
        Queue::fake();
        [$pos, $token] = $this->posWithToken();
        $product = Product::factory()->create();

        $payload = [
            'external_receipt_no' => 'RCPT-1',
            'sold_at' => now()->toIso8601String(),
            'total_amount' => 25.00,
            'items' => [
                ['sku' => $product->sku, 'quantity' => 2, 'unit_price' => 12.50],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/shops/receipts', $payload);

        $response->assertStatus(202);
        Queue::assertPushed(ProcessReceiptIngestion::class);
    }

    public function test_the_queued_job_creates_the_receipt_and_decrements_stock(): void
    {
        [$pos, $token] = $this->posWithToken();
        $product = Product::factory()->create();
        Stock::factory()->create(['location_id' => $pos->location_id, 'product_id' => $product->id, 'quantity' => 10]);

        $payload = [
            'external_receipt_no' => 'RCPT-1',
            'sold_at' => now()->toIso8601String(),
            'total_amount' => 25.00,
            'items' => [
                ['sku' => $product->sku, 'quantity' => 2, 'unit_price' => 12.50],
            ],
        ];

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/shops/receipts', $payload)
            ->assertStatus(202);

        $this->assertDatabaseHas('receipts', [
            'location_id' => $pos->location_id,
            'pos_id' => $pos->id,
            'external_receipt_no' => 'RCPT-1',
        ]);

        $this->assertDatabaseHas('receipt_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $stock = Stock::where('location_id', $pos->location_id)->where('product_id', $product->id)->first();
        $this->assertSame('8.000', $stock->quantity);
    }

    public function test_missing_token_is_rejected(): void
    {
        $this->postJson('/api/shops/receipts', ['sold_at' => now()->toIso8601String(), 'total_amount' => 1, 'items' => []])
            ->assertStatus(401);
    }

    public function test_invalid_token_is_rejected(): void
    {
        $this->withHeader('Authorization', 'Bearer wrong-token')
            ->postJson('/api/shops/receipts', ['sold_at' => now()->toIso8601String(), 'total_amount' => 1, 'items' => []])
            ->assertStatus(401);
    }

    public function test_missing_items_is_rejected(): void
    {
        [$pos, $token] = $this->posWithToken();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/shops/receipts', [
                'sold_at' => now()->toIso8601String(),
                'total_amount' => 10,
                'items' => [],
            ])
            ->assertStatus(422);
    }
}
