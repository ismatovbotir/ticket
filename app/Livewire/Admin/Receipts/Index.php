<?php

namespace App\Livewire\Admin\Receipts;

use App\Models\Location;
use App\Models\Receipt;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $locationId = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Receipt::class);
    }

    public function updatingLocationId(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $receipts = Receipt::query()
            ->with(['location', 'pos', 'items'])
            ->when($this->locationId !== '', fn ($query) => $query->where('location_id', $this->locationId))
            ->orderByDesc('sold_at')
            ->paginate(20);

        return view('livewire.admin.receipts.index', [
            'receipts' => $receipts,
            'locations' => Location::query()->where('type', 'shop')->orderBy('name')->get(),
        ]);
    }
}
