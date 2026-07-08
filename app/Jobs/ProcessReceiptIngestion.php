<?php

namespace App\Jobs;

use App\Enums\IngestionStatus;
use App\Models\ApiIngestionLog;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\Stock;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class ProcessReceiptIngestion implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function __construct(
        public int $ingestionLogId,
        public int $locationId,
        public int $posId,
        public array $data,
    ) {}

    public function handle(): void
    {
        DB::transaction(function () {
            $skus = collect($this->data['items'])->pluck('sku')->unique();
            $products = Product::query()->whereIn('sku', $skus)->get()->keyBy('sku');

            $missing = $skus->diff($products->keys());

            if ($missing->isNotEmpty()) {
                throw new RuntimeException('Unknown product SKU(s): '.$missing->implode(', '));
            }

            $soldAt = $this->data['sold_at'];

            $receipt = Receipt::create([
                'location_id' => $this->locationId,
                'pos_id' => $this->posId,
                'external_receipt_no' => $this->data['external_receipt_no'] ?? null,
                'total_amount' => $this->data['total_amount'],
                'sold_at' => $soldAt,
                'received_at' => now(),
                'raw_payload' => $this->data,
            ]);

            $quantityByProduct = [];

            foreach ($this->data['items'] as $item) {
                $product = $products[$item['sku']];

                $receipt->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => round($item['quantity'] * $item['unit_price'], 2),
                ]);

                $quantityByProduct[$product->id] = ($quantityByProduct[$product->id] ?? 0) + $item['quantity'];
            }

            foreach ($quantityByProduct as $productId => $quantity) {
                $stock = Stock::query()->firstOrCreate(
                    ['location_id' => $this->locationId, 'product_id' => $productId],
                    ['quantity' => 0],
                );

                $stock->decrement('quantity', $quantity);
            }
        });

        ApiIngestionLog::whereKey($this->ingestionLogId)->update(['status' => IngestionStatus::Processed]);
    }

    public function failed(Throwable $exception): void
    {
        ApiIngestionLog::whereKey($this->ingestionLogId)->update([
            'status' => IngestionStatus::Failed,
            'error_message' => $exception->getMessage(),
        ]);
    }
}
