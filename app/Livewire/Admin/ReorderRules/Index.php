<?php

namespace App\Livewire\Admin\ReorderRules;

use App\Models\ReorderRule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public function mount(): void
    {
        $this->authorize('viewAny', ReorderRule::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $rules = ReorderRule::query()
            ->with(['location', 'product'])
            ->when($this->search !== '', function ($query) {
                $query->where(function ($query) {
                    $query->whereHas('product', function ($query) {
                        $query->where('name', 'like', "%{$this->search}%")->orWhere('sku', 'like', "%{$this->search}%");
                    })->orWhereHas('location', function ($query) {
                        $query->where('name', 'like', "%{$this->search}%");
                    });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('livewire.admin.reorder-rules.index', ['rules' => $rules]);
    }
}
