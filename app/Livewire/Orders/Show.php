<?php

namespace App\Livewire\Orders;

use App\Enums\OrderStatus;
use App\Enums\StockMovementReason;
use App\Models\Order;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Show extends Component
{
    public Order $order;

    public bool $showRejectForm = false;

    public string $rejectedReason = '';

    public function mount(Order $order): void
    {
        $this->authorize('view', $order);

        $this->order = $order->load(['items.product', 'sourceLocation', 'destinationLocation', 'creator', 'approver', 'fulfiller']);
    }

    public function approve(): void
    {
        $this->authorize('approve', $this->order);
        abort_unless($this->order->status === OrderStatus::PendingApproval, 400);

        $this->order->update([
            'status' => OrderStatus::Approved,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $this->order->refresh();
    }

    public function reject(): void
    {
        $this->authorize('reject', $this->order);
        abort_unless($this->order->status === OrderStatus::PendingApproval, 400);

        $data = $this->validate([
            'rejectedReason' => ['required', 'string', 'max:1000'],
        ]);

        $this->order->update([
            'status' => OrderStatus::Rejected,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejected_reason' => $data['rejectedReason'],
        ]);

        $this->order->refresh();
        $this->showRejectForm = false;
    }

    public function fulfill(): void
    {
        $this->authorize('fulfill', $this->order);
        abort_unless($this->order->status === OrderStatus::Approved, 400);

        DB::transaction(function () {
            foreach ($this->order->items as $item) {
                $item->update(['quantity_fulfilled' => $item->quantity_requested]);

                $sourceStock = Stock::query()->firstOrCreate(
                    ['location_id' => $this->order->source_location_id, 'product_id' => $item->product_id],
                    ['quantity' => 0],
                );
                $sourceStock->decrement('quantity', $item->quantity_requested);

                $destinationStock = Stock::query()->firstOrCreate(
                    ['location_id' => $this->order->destination_location_id, 'product_id' => $item->product_id],
                    ['quantity' => 0],
                );
                $destinationStock->increment('quantity', $item->quantity_requested);

                StockMovement::create([
                    'location_id' => $this->order->source_location_id,
                    'product_id' => $item->product_id,
                    'quantity_delta' => -$item->quantity_requested,
                    'reason' => StockMovementReason::OrderFulfillmentOut,
                    'reference_type' => Order::class,
                    'reference_id' => $this->order->id,
                    'created_by' => auth()->id(),
                ]);

                StockMovement::create([
                    'location_id' => $this->order->destination_location_id,
                    'product_id' => $item->product_id,
                    'quantity_delta' => $item->quantity_requested,
                    'reason' => StockMovementReason::OrderFulfillmentIn,
                    'reference_type' => Order::class,
                    'reference_id' => $this->order->id,
                    'created_by' => auth()->id(),
                ]);
            }

            $this->order->update([
                'status' => OrderStatus::Fulfilled,
                'fulfilled_by' => auth()->id(),
                'fulfilled_at' => now(),
            ]);
        });

        $this->order->refresh();
    }

    public function cancel(): void
    {
        $this->authorize('cancel', $this->order);
        abort_unless(in_array($this->order->status, [OrderStatus::PendingApproval, OrderStatus::Approved], true), 400);

        $this->order->update(['status' => OrderStatus::Cancelled]);

        $this->order->refresh();
    }

    public function render()
    {
        return view('livewire.orders.show');
    }
}
