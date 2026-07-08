<?php

namespace App\Livewire\Dashboard;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Receipt;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class DailySales extends Component
{
    public function render()
    {
        $user = auth()->user();
        $today = now()->startOfDay();

        $todaysReceipts = Receipt::query()
            ->whereDate('sold_at', $today)
            ->when($user->isOperator(), fn ($query) => $query->where('location_id', $user->location_id));

        $shopBreakdown = null;

        if ($user->isAdmin()) {
            $shopBreakdown = Receipt::query()
                ->whereDate('sold_at', $today)
                ->join('locations', 'locations.id', '=', 'receipts.location_id')
                ->selectRaw('locations.id, locations.name, SUM(receipts.total_amount) as total, COUNT(*) as receipt_count')
                ->groupBy('locations.id', 'locations.name')
                ->orderByDesc('total')
                ->get();
        }

        return view('livewire.dashboard.daily-sales', [
            'totalSales' => (clone $todaysReceipts)->sum('total_amount'),
            'receiptCount' => (clone $todaysReceipts)->count(),
            'pendingOrders' => Order::query()->visibleTo($user)->where('status', OrderStatus::PendingApproval)->count(),
            'shopBreakdown' => $shopBreakdown,
        ]);
    }
}
