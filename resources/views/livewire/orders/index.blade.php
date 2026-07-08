<div class="mx-auto max-w-4xl">
    <x-ui.page-header :title="__('Orders')">
        <x-slot:actions>
            <x-ui.button tag="a" href="{{ route('orders.create') }}">
                <x-icon name="plus" class="size-4" /> {{ __('New order') }}
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="mt-4">
        <x-ui.select wire:model.live="status" class="sm:w-64">
            <option value="">{{ __('All statuses') }}</option>
            @foreach ($statuses as $statusOption)
                <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
            @endforeach
        </x-ui.select>
    </div>

    {{-- Mobile card list --}}
    <div class="mt-4 space-y-3 md:hidden">
        @forelse ($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="block">
                <x-ui.card class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-medium text-slate-900">{{ __('Order #:id', ['id' => $order->id]) }}</p>
                            <p class="text-sm text-slate-500">{{ $order->destinationLocation->name }}</p>
                            <p class="text-sm text-slate-500">{{ __('by :name', ['name' => $order->creator->name]) }} &middot; {{ $order->created_at->format('M j, Y') }}</p>
                        </div>
                        <x-ui.badge :color="$order->status->color()" class="whitespace-nowrap">
                            {{ $order->status->label() }}
                        </x-ui.badge>
                    </div>
                </x-ui.card>
            </a>
        @empty
            <x-ui.empty-state icon="clipboard" :title="__('No orders found')" />
        @endforelse
    </div>

    {{-- Desktop table --}}
    <x-ui.card class="mt-4 hidden overflow-hidden md:block">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Order') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Shop') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Created by') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Date') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($orders as $order)
                    <tr class="cursor-pointer hover:bg-slate-50" onclick="window.location='{{ route('orders.show', $order) }}'">
                        <td class="px-4 py-3 font-medium text-slate-900">#{{ $order->id }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $order->destinationLocation->name }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $order->creator->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $order->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :color="$order->status->color()">
                                {{ $order->status->label() }}
                            </x-ui.badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10">
                            <x-ui.empty-state icon="clipboard" :title="__('No orders found')" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
