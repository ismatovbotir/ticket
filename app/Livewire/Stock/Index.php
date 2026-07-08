<?php

namespace App\Livewire\Stock;

use App\Enums\StockMovementReason;
use App\Models\Location;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $tab = 'mine';

    public ?int $locationId = null;

    public ?int $adjustingStockId = null;

    public string $newQuantity = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Stock::class);

        if (auth()->user()->isOperator()) {
            $this->locationId = auth()->user()->location_id;
        }
    }

    public function switchTab(string $tab): void
    {
        $this->tab = $tab;
        $this->locationId = $tab === 'mine' ? auth()->user()->location_id : null;
        $this->adjustingStockId = null;
        $this->resetPage();
    }

    public function startAdjust(int $stockId, string $currentQuantity): void
    {
        $stock = Stock::findOrFail($stockId);
        $this->authorize('update', $stock);

        $this->adjustingStockId = $stockId;
        $this->newQuantity = $currentQuantity;
    }

    public function saveAdjust(): void
    {
        $stock = Stock::findOrFail($this->adjustingStockId);
        $this->authorize('update', $stock);

        $data = $this->validate([
            'newQuantity' => ['required', 'numeric', 'min:0'],
        ]);

        $delta = $data['newQuantity'] - $stock->quantity;

        DB::transaction(function () use ($stock, $data, $delta) {
            $stock->update(['quantity' => $data['newQuantity']]);

            StockMovement::create([
                'location_id' => $stock->location_id,
                'product_id' => $stock->product_id,
                'quantity_delta' => $delta,
                'reason' => StockMovementReason::Adjustment,
                'created_by' => auth()->id(),
            ]);
        });

        $this->adjustingStockId = null;
        $this->newQuantity = '';
    }

    public function cancelAdjust(): void
    {
        $this->adjustingStockId = null;
        $this->newQuantity = '';
    }

    public function render()
    {
        $user = auth()->user();
        $isOperator = $user->isOperator();

        $stocks = Stock::query()
            ->with(['location', 'product'])
            ->when($this->locationId, fn ($query) => $query->where('location_id', $this->locationId))
            ->when(
                $isOperator && $this->tab === 'others' && ! $this->locationId,
                fn ($query) => $query->where('location_id', '!=', $user->location_id)
            )
            ->whereHas('location', fn ($query) => $query->where('type', 'shop'))
            ->orderBy('location_id')
            ->orderByDesc('quantity')
            ->paginate(20);

        return view('livewire.stock.index', [
            'stocks' => $stocks,
            'locations' => $isOperator
                ? Location::query()->where('type', 'shop')->where('id', '!=', $user->location_id)->orderBy('name')->get()
                : Location::query()->where('type', 'shop')->orderBy('name')->get(),
            'isOperator' => $isOperator,
        ]);
    }
}
