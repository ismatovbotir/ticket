<?php

namespace App\Jobs;

use App\Enums\IngestionStatus;
use App\Models\ApiIngestionLog;
use App\Models\Group;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductBarcode;
use App\Models\ReorderRule;
use App\Models\Stock;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProcessLocalItemsBatch implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function __construct(public int $ingestionLogId, public array $items) {}

    public function handle(): void
    {
        $warnings = [];

        DB::transaction(function () use (&$warnings) {
            $now = now();

            foreach ($this->items as $data) {
                $oneCId = (string) $data['id'];

                $attributes = [
                    'sku' => $data['mark'],
                    'name' => $data['name'],
                    'class_code' => $data['class_code'] ?? null,
                    'package_code' => isset($data['package_code']) ? (string) $data['package_code'] : null,
                    'synced_at' => $now,
                ];

                if (isset($data['group'])) {
                    $group = Group::query()->updateOrCreate(
                        ['one_c_id' => (string) $data['group']['id']],
                        ['name' => $data['group']['name']],
                    );

                    $attributes['group_id'] = $group->id;
                }

                $sellingPrice = collect($data['price'] ?? [])
                    ->first(fn ($entry) => ($entry['price']['name'] ?? null) === 'Sotish narxi');

                if ($sellingPrice) {
                    $attributes['price'] = $sellingPrice['value'];
                } elseif (! Product::query()->where('one_c_id', $oneCId)->exists()) {
                    $attributes['price'] = 0;
                    $warnings[] = "No 'Sotish narxi' price found for new product {$oneCId}, defaulted to 0";
                }

                $product = Product::query()->updateOrCreate(['one_c_id' => $oneCId], $attributes);

                if (array_key_exists('barcode', $data)) {
                    $product->barcodes()->whereNotIn('barcode', $data['barcode'])->delete();

                    foreach ($data['barcode'] as $barcode) {
                        ProductBarcode::query()->updateOrCreate(['barcode' => $barcode], ['product_id' => $product->id]);
                    }
                }

                $stockByShop = collect($data['qty'] ?? [])->keyBy(fn ($entry) => (string) $entry['shop']['id']);
                $orderByShop = collect($data['order'] ?? [])->keyBy(fn ($entry) => (string) $entry['shop']['id']);

                foreach ($stockByShop->keys()->merge($orderByShop->keys())->unique() as $shopOneCId) {
                    $location = Location::query()->where('one_c_id', $shopOneCId)->first();

                    if (! $location) {
                        $warnings[] = "Unknown shop id '{$shopOneCId}' for product {$oneCId}";

                        continue;
                    }

                    if ($stockByShop->has($shopOneCId)) {
                        Stock::query()->updateOrCreate(
                            ['location_id' => $location->id, 'product_id' => $product->id],
                            ['quantity' => $stockByShop[$shopOneCId]['value']],
                        );
                    }

                    if ($orderByShop->has($shopOneCId)) {
                        ReorderRule::query()->updateOrCreate(
                            ['location_id' => $location->id, 'product_id' => $product->id],
                            [
                                'min_quantity' => $orderByShop[$shopOneCId]['min'],
                                'max_quantity' => $orderByShop[$shopOneCId]['max'],
                            ],
                        );
                    }
                }
            }
        });

        ApiIngestionLog::whereKey($this->ingestionLogId)->update([
            'status' => IngestionStatus::Processed,
            'error_message' => $warnings === [] ? null : implode('; ', $warnings),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        ApiIngestionLog::whereKey($this->ingestionLogId)->update([
            'status' => IngestionStatus::Failed,
            'error_message' => $exception->getMessage(),
        ]);
    }
}
