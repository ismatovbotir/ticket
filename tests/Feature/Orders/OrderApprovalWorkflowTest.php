<?php

namespace Tests\Feature\Orders;

use App\Enums\OrderStatus;
use App\Livewire\Orders\Create;
use App\Livewire\Orders\Show;
use App\Models\Location;
use App\Models\Order;
use App\Models\Product;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OrderApprovalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_drafted_order_requires_approval(): void
    {
        Location::factory()->warehouse()->create();
        $shop = Location::factory()->create();
        $operator = User::factory()->operator($shop)->create();
        $product = Product::factory()->create();

        Livewire::actingAs($operator)
            ->test(Create::class)
            ->set('items', [['product_id' => $product->id, 'quantity' => '10']])
            ->call('save');

        $order = Order::first();
        $this->assertSame(OrderStatus::PendingApproval, $order->status);
        $this->assertSame($shop->id, $order->destination_location_id);
        $this->assertSame($operator->id, $order->created_by);
    }

    public function test_admin_created_order_is_auto_approved(): void
    {
        Location::factory()->warehouse()->create();
        $shop = Location::factory()->create();
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        Livewire::actingAs($admin)
            ->test(Create::class)
            ->set('destinationLocationId', $shop->id)
            ->set('items', [['product_id' => $product->id, 'quantity' => '10']])
            ->call('save');

        $order = Order::first();
        $this->assertSame(OrderStatus::Approved, $order->status);
        $this->assertSame($admin->id, $order->approved_by);
    }

    public function test_operator_cannot_approve_their_own_order(): void
    {
        Location::factory()->warehouse()->create();
        $shop = Location::factory()->create();
        $operator = User::factory()->operator($shop)->create();

        $order = Order::factory()->create([
            'destination_location_id' => $shop->id,
            'created_by' => $operator->id,
            'status' => OrderStatus::PendingApproval,
        ]);

        Livewire::actingAs($operator)
            ->test(Show::class, ['order' => $order])
            ->call('approve')
            ->assertForbidden();

        $this->assertSame(OrderStatus::PendingApproval, $order->fresh()->status);
    }

    public function test_admin_can_approve_and_reject_orders(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => OrderStatus::PendingApproval]);

        Livewire::actingAs($admin)
            ->test(Show::class, ['order' => $order])
            ->call('approve');

        $order->refresh();
        $this->assertSame(OrderStatus::Approved, $order->status);
        $this->assertSame($admin->id, $order->approved_by);
        $this->assertNotNull($order->approved_at);

        $order2 = Order::factory()->create(['status' => OrderStatus::PendingApproval]);

        Livewire::actingAs($admin)
            ->test(Show::class, ['order' => $order2])
            ->set('rejectedReason', 'Out of stock at warehouse')
            ->call('reject');

        $order2->refresh();
        $this->assertSame(OrderStatus::Rejected, $order2->status);
        $this->assertSame('Out of stock at warehouse', $order2->rejected_reason);
    }

    public function test_fulfilling_an_approved_order_moves_stock(): void
    {
        $warehouse = Location::factory()->warehouse()->create();
        $shop = Location::factory()->create();
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $order = Order::factory()->create([
            'source_location_id' => $warehouse->id,
            'destination_location_id' => $shop->id,
            'status' => OrderStatus::Approved,
        ]);
        $order->items()->create(['product_id' => $product->id, 'quantity_requested' => 5]);

        Livewire::actingAs($admin)
            ->test(Show::class, ['order' => $order])
            ->call('fulfill');

        $order->refresh();
        $this->assertSame(OrderStatus::Fulfilled, $order->status);
        $this->assertSame('5.000', $order->items->first()->quantity_fulfilled);

        $shopStock = Stock::where('location_id', $shop->id)->where('product_id', $product->id)->first();
        $warehouseStock = Stock::where('location_id', $warehouse->id)->where('product_id', $product->id)->first();

        $this->assertSame('5.000', $shopStock->quantity);
        $this->assertSame('-5.000', $warehouseStock->quantity);
    }

    public function test_cannot_fulfill_an_order_that_is_not_approved(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => OrderStatus::PendingApproval]);

        Livewire::actingAs($admin)
            ->test(Show::class, ['order' => $order])
            ->call('fulfill')
            ->assertStatus(400);
    }

    public function test_order_can_be_cancelled_while_pending_or_approved(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => OrderStatus::PendingApproval]);

        Livewire::actingAs($admin)
            ->test(Show::class, ['order' => $order])
            ->call('cancel');

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
    }
}
