<?php

namespace Tests\Unit\Services;

use App\Enums\SuggestionBasis;
use App\Models\Location;
use App\Models\Pos;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\ReorderRule;
use App\Models\Stock;
use App\Models\User;
use App\Services\OrderSuggestionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderSuggestionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_uses_velocity_when_enough_sales_history_exists(): void
    {
        $shop = Location::factory()->create();
        $pos = Pos::factory()->create(['location_id' => $shop->id]);
        $product = Product::factory()->create();

        Stock::factory()->create(['location_id' => $shop->id, 'product_id' => $product->id, 'quantity' => 5]);

        // 10 distinct days of sales, 4 units/day.
        for ($i = 1; $i <= 10; $i++) {
            $receipt = Receipt::factory()->create([
                'location_id' => $shop->id,
                'pos_id' => $pos->id,
                'sold_at' => now()->subDays($i),
                'received_at' => now()->subDays($i),
            ]);

            ReceiptItem::factory()->create([
                'receipt_id' => $receipt->id,
                'product_id' => $product->id,
                'quantity' => 4,
            ]);
        }

        $result = app(OrderSuggestionService::class)->suggestFor($shop, $product);

        $this->assertSame(SuggestionBasis::Velocity, $result->basis);
        // avg daily sales = (10 days * 4 units) / 30-day window ≈ 1.333
        $this->assertEqualsWithDelta(1.333, $result->avgDailySales, 0.01);
        // suggested = (avg * 7-day lead time) - current stock, floored at 0
        $this->assertEqualsWithDelta(max(0, 1.333 * 7 - 5), $result->suggestedQuantity, 0.1);
    }

    public function test_it_falls_back_to_reorder_rule_when_history_is_insufficient(): void
    {
        $shop = Location::factory()->create();
        $product = Product::factory()->create();
        $admin = User::factory()->admin()->create();

        Stock::factory()->create(['location_id' => $shop->id, 'product_id' => $product->id, 'quantity' => 3]);

        ReorderRule::factory()->create([
            'location_id' => $shop->id,
            'product_id' => $product->id,
            'min_quantity' => 10,
            'max_quantity' => 50,
            'created_by' => $admin->id,
        ]);

        $result = app(OrderSuggestionService::class)->suggestFor($shop, $product);

        $this->assertSame(SuggestionBasis::Threshold, $result->basis);
        $this->assertSame(47.0, $result->suggestedQuantity);
    }

    public function test_it_suggests_nothing_when_stock_is_above_the_reorder_minimum(): void
    {
        $shop = Location::factory()->create();
        $product = Product::factory()->create();
        $admin = User::factory()->admin()->create();

        Stock::factory()->create(['location_id' => $shop->id, 'product_id' => $product->id, 'quantity' => 20]);

        ReorderRule::factory()->create([
            'location_id' => $shop->id,
            'product_id' => $product->id,
            'min_quantity' => 10,
            'max_quantity' => 50,
            'created_by' => $admin->id,
        ]);

        $result = app(OrderSuggestionService::class)->suggestFor($shop, $product);

        $this->assertSame(SuggestionBasis::Threshold, $result->basis);
        $this->assertSame(0.0, $result->suggestedQuantity);
    }

    public function test_it_returns_none_when_there_is_no_data_at_all(): void
    {
        $shop = Location::factory()->create();
        $product = Product::factory()->create();

        $result = app(OrderSuggestionService::class)->suggestFor($shop, $product);

        $this->assertSame(SuggestionBasis::None, $result->basis);
        $this->assertSame(0.0, $result->suggestedQuantity);
    }
}
