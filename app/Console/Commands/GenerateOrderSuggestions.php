<?php

namespace App\Console\Commands;

use App\Models\Location;
use App\Models\OrderSuggestion;
use App\Models\Product;
use App\Services\OrderSuggestionService;
use Illuminate\Console\Command;

class GenerateOrderSuggestions extends Command
{
    protected $signature = 'orders:generate-suggestions';

    protected $description = 'Recompute replenishment suggestions for every active shop/product combination';

    public function handle(OrderSuggestionService $service): int
    {
        $shops = Location::query()->where('type', 'shop')->where('is_active', true)->get();
        $products = Product::query()->where('is_active', true)->get();

        foreach ($shops as $shop) {
            foreach ($products as $product) {
                $result = $service->suggestFor($shop, $product);

                OrderSuggestion::updateOrCreate(
                    ['location_id' => $shop->id, 'product_id' => $product->id],
                    [
                        'suggested_quantity' => $result->suggestedQuantity,
                        'basis' => $result->basis,
                        'current_stock_snapshot' => $result->currentStock,
                        'avg_daily_sales' => $result->avgDailySales,
                        'computed_at' => now(),
                    ],
                );
            }
        }

        $this->info("Recomputed suggestions for {$shops->count()} shop(s) x {$products->count()} product(s).");

        return self::SUCCESS;
    }
}
