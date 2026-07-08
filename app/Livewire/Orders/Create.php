<?php

namespace App\Livewire\Orders;

use App\Enums\OrderStatus;
use App\Models\Location;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderSuggestionService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Create extends Component
{
    public ?int $destinationLocationId = null;

    /** @var array<int, array{product_id: ?int, quantity: string}> */
    public array $items = [
        ['product_id' => null, 'quantity' => ''],
    ];

    public string $notes = '';

    /** @var array<int, array{quantity: float, basis: string}> */
    public array $suggestions = [];

    public function mount(): void
    {
        $this->authorize('create', Order::class);

        if (auth()->user()->isOperator()) {
            $this->destinationLocationId = auth()->user()->location_id;
        }
    }

    public function updated(string $name): void
    {
        if ($name === 'destinationLocationId') {
            foreach (array_keys($this->items) as $index) {
                $this->computeSuggestion($index);
            }

            return;
        }

        if (preg_match('/^items\.(\d+)\.product_id$/', $name, $matches)) {
            $this->computeSuggestion((int) $matches[1]);
        }
    }

    public function addItem(): void
    {
        $this->items[] = ['product_id' => null, 'quantity' => ''];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index], $this->suggestions[$index]);
        $this->items = array_values($this->items);
        $this->suggestions = array_values($this->suggestions);
    }

    public function useSuggestedQuantity(int $index): void
    {
        if (isset($this->suggestions[$index])) {
            $this->items[$index]['quantity'] = (string) round($this->suggestions[$index]['quantity'], 3);
        }
    }

    protected function computeSuggestion(int $index): void
    {
        $productId = $this->items[$index]['product_id'] ?? null;
        $locationId = auth()->user()->isAdmin() ? $this->destinationLocationId : auth()->user()->location_id;

        if (! $productId || ! $locationId) {
            unset($this->suggestions[$index]);

            return;
        }

        $location = Location::find($locationId);
        $product = Product::find($productId);

        if (! $location || ! $product) {
            unset($this->suggestions[$index]);

            return;
        }

        $result = app(OrderSuggestionService::class)->suggestFor($location, $product);

        $this->suggestions[$index] = [
            'quantity' => $result->suggestedQuantity,
            'basis' => $result->basis->value,
        ];
    }

    public function save(): void
    {
        $user = auth()->user();

        $rules = [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string'],
        ];

        if ($user->isAdmin()) {
            $rules['destinationLocationId'] = ['required', 'exists:locations,id'];
        }

        $data = $this->validate($rules);

        $destinationLocationId = $user->isAdmin() ? $data['destinationLocationId'] : $user->location_id;

        $warehouseId = Location::query()->where('type', 'warehouse')->value('id');

        $order = DB::transaction(function () use ($data, $destinationLocationId, $warehouseId, $user) {
            $order = Order::create([
                'source_location_id' => $warehouseId,
                'destination_location_id' => $destinationLocationId,
                'status' => $user->isAdmin() ? OrderStatus::Approved : OrderStatus::PendingApproval,
                'created_by' => $user->id,
                'approved_by' => $user->isAdmin() ? $user->id : null,
                'approved_at' => $user->isAdmin() ? now() : null,
                'notes' => $data['notes'] ?: null,
            ]);

            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity_requested' => $item['quantity'],
                ]);
            }

            return $order;
        });

        $this->redirect(route('orders.show', $order), navigate: true);
    }

    public function render()
    {
        $user = auth()->user();

        return view('livewire.orders.create', [
            'shops' => $user->isAdmin()
                ? Location::query()->where('type', 'shop')->orderBy('name')->get()
                : collect(),
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}
