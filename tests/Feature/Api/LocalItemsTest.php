<?php

namespace Tests\Feature\Api;

use App\Jobs\ProcessLocalItemsBatch;
use App\Models\ApiIngestionLog;
use App\Models\Group;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductBarcode;
use App\Models\ReorderRule;
use App\Models\Stock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LocalItemsTest extends TestCase
{
    use RefreshDatabase;

    protected function samplePayload(): array
    {
        return [
            [
                'id' => 123,
                'group' => ['id' => 5, 'name' => 'Magizlar'],
                'mark' => 'MARK-123',
                'name' => 'Ajwa keshu yongoq',
                'barcode' => ['1231231231', '123123123'],
                'qty' => [
                    ['shop' => ['id' => 1, 'name' => 'Magazin 1'], 'value' => 125],
                    ['shop' => ['id' => 2, 'name' => 'Magazin 2'], 'value' => 300],
                ],
                'price' => [
                    ['price' => ['id' => 1, 'name' => 'Olish narxi'], 'value' => 25000],
                    ['price' => ['id' => 2, 'name' => 'Sotish narxi'], 'value' => 35000],
                ],
                'order' => [
                    ['shop' => ['id' => 1, 'name' => 'Magazin 1'], 'min' => 123, 'max' => 1000],
                    ['shop' => ['id' => 2, 'name' => 'Magazin 2'], 'min' => 300, 'max' => 1500],
                ],
                'class_code' => '012345678978548748',
                'package_code' => 1234567,
            ],
        ];
    }

    public function test_request_from_local_ip_is_accepted_and_queued(): void
    {
        Queue::fake();

        $response = $this->postJson('/api/local/items', $this->samplePayload());

        $response->assertStatus(202);
        Queue::assertPushed(ProcessLocalItemsBatch::class);
        $this->assertSame('local_items', ApiIngestionLog::first()->source->value);
    }

    public function test_request_from_a_non_local_ip_is_rejected(): void
    {
        $response = $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->postJson('/api/local/items', $this->samplePayload());

        $response->assertStatus(403);
    }

    public function test_the_queued_job_upserts_product_barcodes_stock_and_reorder_rules(): void
    {
        $shop1 = Location::factory()->create(['one_c_id' => '1']);
        $shop2 = Location::factory()->create(['one_c_id' => '2']);

        $this->postJson('/api/local/items', $this->samplePayload())->assertStatus(202);

        $product = Product::where('one_c_id', '123')->first();
        $this->assertNotNull($product);
        $this->assertSame('MARK-123', $product->sku);
        $this->assertSame('Ajwa keshu yongoq', $product->name);
        $this->assertSame('35000.00', $product->price);
        $this->assertSame('012345678978548748', $product->class_code);
        $this->assertSame('1234567', $product->package_code);

        $group = Group::where('one_c_id', '5')->first();
        $this->assertNotNull($group);
        $this->assertSame('Magizlar', $group->name);
        $this->assertSame($group->id, $product->group_id);

        $this->assertSame(2, ProductBarcode::where('product_id', $product->id)->count());
        $this->assertDatabaseHas('product_barcodes', ['barcode' => '1231231231', 'product_id' => $product->id]);

        $stock1 = Stock::where('location_id', $shop1->id)->where('product_id', $product->id)->first();
        $stock2 = Stock::where('location_id', $shop2->id)->where('product_id', $product->id)->first();
        $this->assertSame('125.000', $stock1->quantity);
        $this->assertSame('300.000', $stock2->quantity);

        $rule1 = ReorderRule::where('location_id', $shop1->id)->where('product_id', $product->id)->first();
        $this->assertSame('123.000', $rule1->min_quantity);
        $this->assertSame('1000.000', $rule1->max_quantity);
    }

    public function test_unknown_shop_id_is_skipped_with_a_warning(): void
    {
        $this->postJson('/api/local/items', $this->samplePayload())->assertStatus(202);

        $this->assertDatabaseCount('stocks', 0);

        $log = ApiIngestionLog::first();
        $this->assertSame('processed', $log->status->value);
        $this->assertStringContainsString("Unknown shop id '1'", $log->error_message);
    }

    public function test_malformed_payload_is_rejected(): void
    {
        $this->postJson('/api/local/items', [
            ['mark' => 'MARK-123'], // missing required id/name
        ])->assertStatus(422);
    }

    public function test_empty_array_is_rejected(): void
    {
        $this->postJson('/api/local/items', [])->assertStatus(422);
    }
}
