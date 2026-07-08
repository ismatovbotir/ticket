<?php

namespace App\Livewire\Admin\Users;

use App\Enums\UserRole;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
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

    public string $email = '';

    public string $password = '';

    public string $role = 'operator';

    public ?int $location_id = null;

    public bool $is_active = true;

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function create(): void
    {
        $this->authorize('create', User::class);

        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->authorize('update', $user);

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = '';
        $this->role = $user->role->value;
        $this->location_id = $user->location_id;
        $this->is_active = $user->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize($this->editingId ? 'update' : 'create', $this->editingId ? User::findOrFail($this->editingId) : User::class);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->editingId)],
            'password' => [$this->editingId ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'location_id' => [Rule::requiredIf($this->role === UserRole::Operator->value), 'nullable', 'exists:locations,id'],
            'is_active' => ['boolean'],
        ]);

        if ($data['role'] === UserRole::Admin->value) {
            $data['location_id'] = null;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        User::updateOrCreate(['id' => $this->editingId], $data);

        $this->cancel();
    }

    public function validationAttributes(): array
    {
        return ['location_id' => __('Shop')];
    }

    public function delete(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->authorize('delete', $user);

        $user->delete();
    }

    public function cancel(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'email', 'password', 'location_id']);
        $this->role = 'operator';
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.users.index', [
            'users' => User::query()->with('location')->orderBy('name')->paginate(20),
            'locations' => Location::query()->where('type', 'shop')->orderBy('name')->get(),
            'roles' => UserRole::cases(),
        ]);
    }
}
