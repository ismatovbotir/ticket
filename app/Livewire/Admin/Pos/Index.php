<?php

namespace App\Livewire\Admin\Pos;

use App\Models\Location;
use App\Models\Pos;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $location_id = null;

    public string $name = '';

    public string $code = '';

    public ?int $issuedTokenForId = null;

    public string $issuedToken = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Pos::class);
    }

    public function create(): void
    {
        $this->authorize('create', Pos::class);

        $this->reset(['location_id', 'name', 'code']);
        $this->resetErrorBag();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('create', Pos::class);

        $data = $this->validate([
            'location_id' => ['required', 'exists:locations,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('pos', 'code')],
        ]);

        Pos::create([...$data, 'is_active' => true]);

        $this->cancel();
    }

    public function cancel(): void
    {
        $this->reset(['location_id', 'name', 'code']);
        $this->resetErrorBag();
        $this->showForm = false;
    }

    public function issueToken(int $posId): void
    {
        $pos = Pos::findOrFail($posId);
        $this->authorize('update', $pos);

        $this->issuedTokenForId = $pos->id;
        $this->issuedToken = $pos->issueApiToken();
    }

    public function toggleActive(int $posId): void
    {
        $pos = Pos::findOrFail($posId);
        $this->authorize('update', $pos);

        $pos->update(['is_active' => ! $pos->is_active]);
    }

    public function render()
    {
        return view('livewire.admin.pos.index', [
            'terminals' => Pos::query()->with('location')->orderBy('location_id')->orderBy('name')->paginate(20),
            'locations' => Location::query()->orderBy('name')->get(),
        ]);
    }
}
