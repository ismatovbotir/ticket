<?php

namespace App\Services;

use App\Enums\SuggestionBasis;
use App\Models\Location;
use App\Models\Product;
use App\Models\ReceiptItem;
use App\Models\ReorderRule;
use App\Models\Stock;

class OrderSuggestionService
{
    public function suggestFor(Location $location, Product $product): OrderSuggestionResult
    {
        $windowDays = (int) config('inventory.velocity_window_days');
        $minHistoryDays = (int) config('inventory.min_history_days');
        $leadTimeDays = (int) config('inventory.lead_time_days');

        $currentStock = (float) (Stock::query()
            ->where('location_id', $location->id)
            ->where('product_id', $product->id)
            ->value('quantity') ?? 0);

        $salesByDay = ReceiptItem::query()
            ->join('receipts', 'receipts.id', '=', 'receipt_items.receipt_id')
            ->where('receipts.location_id', $location->id)
            ->where('receipt_items.product_id', $product->id)
            ->where('receipts.sold_at', '>=', now()->subDays($windowDays))
            ->selectRaw('DATE(receipts.sold_at) as sale_date, SUM(receipt_items.quantity) as qty')
            ->groupBy('sale_date')
            ->pluck('qty', 'sale_date');

        if ($salesByDay->count() >= $minHistoryDays) {
            $avgDailySales = (float) $salesByDay->sum() / $windowDays;
            $suggestedQuantity = max(0, ($avgDailySales * $leadTimeDays) - $currentStock);

            return new OrderSuggestionResult($suggestedQuantity, SuggestionBasis::Velocity, $currentStock, $avgDailySales);
        }

        $rule = ReorderRule::query()
            ->where('location_id', $location->id)
            ->where('product_id', $product->id)
            ->first();

        if ($rule && $currentStock < $rule->min_quantity) {
            $suggestedQuantity = max(0, (float) $rule->max_quantity - $currentStock);

            return new OrderSuggestionResult($suggestedQuantity, SuggestionBasis::Threshold, $currentStock, null);
        }

        if ($rule) {
            return new OrderSuggestionResult(0, SuggestionBasis::Threshold, $currentStock, null);
        }

        return new OrderSuggestionResult(0, SuggestionBasis::None, $currentStock, null);
    }
}
