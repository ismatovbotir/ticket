<?php

namespace App\Livewire\Admin\Locations;

use App\Enums\LocationType;
use App\Models\Location;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $code = '';

    public string $one_c_id = '';

    public string $type = 'shop';

    public string $address = '';

    public string $phone = '';

    public bool $is_active = true;

    public function mount(): void
    {
        $this->authorize('viewAny', Location::class);
    }

    public function create(): void
    {
        $this->authorize('create', Location::class);

        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $locationId): void
    {
        $location = Location::findOrFail($locationId);
        $this->authorize('update', $location);

        $this->editingId = $location->id;
        $this->name = $location->name;
        $this->code = $location->code;
        $this->one_c_id = $location->one_c_id ?? '';
        $this->type = $location->type->value;
        $this->address = $location->address ?? '';
        $this->phone = $location->phone ?? '';
        $this->is_active = $location->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize($this->editingId ? 'update' : 'create', $this->editingId ? Location::findOrFail($this->editingId) : Location::class);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('locations', 'code')->ignore($this->editingId)],
            'one_c_id' => ['nullable', 'string', 'max:255', Rule::unique('locations', 'one_c_id')->ignore($this->editingId)],
            'type' => ['required', Rule::enum(LocationType::class)],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $data['one_c_id'] = $data['one_c_id'] ?: null;

        Location::updateOrCreate(['id' => $this->editingId], $data);

        $this->cancel();
    }

    public function cancel(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'code', 'one_c_id', 'address', 'phone']);
        $this->type = 'shop';
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.locations.index', [
            'locations' => Location::query()->orderBy('type')->orderBy('name')->paginate(20),
            'types' => LocationType::cases(),
        ]);
    }
}
