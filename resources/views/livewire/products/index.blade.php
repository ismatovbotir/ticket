<div class="mx-auto max-w-4xl">
    <x-ui.page-header :title="__('Products')" :subtitle="__('Synced from 1C. You can only override the active flag here.')" />

    <div class="mt-4">
        <x-ui.input
            wire:model.live.debounce.300ms="search"
            type="search"
            placeholder="{{ __('Search by name or SKU...') }}"
        />
    </div>

    {{-- Mobile card list --}}
    <div class="mt-4 space-y-3 md:hidden">
        @forelse ($products as $product)
            <x-ui.card class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-medium text-slate-900">{{ $product->name }}</p>
                        <p class="text-sm text-slate-500">{{ $product->sku }} &middot; {{ $product->unit }}</p>
                        @if ($product->group)
                            <p class="text-sm text-slate-500">{{ $product->group->name }}</p>
                        @endif
                    </div>
                    <p class="whitespace-nowrap font-medium text-slate-900">${{ number_format($product->price, 2) }}</p>
                </div>

                <div class="mt-3 flex items-center justify-between">
                    <x-ui.badge :color="$product->is_active ? 'green' : 'slate'">
                        {{ $product->is_active ? __('Active') : __('Inactive') }}
                    </x-ui.badge>

                    <button wire:click="toggleActive({{ $product->id }})" class="text-sm font-medium text-brand-600 hover:text-brand-500">
                        {{ $product->is_active ? __('Deactivate') : __('Activate') }}
                    </button>
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty-state icon="cube" :title="__('No products found')" :description="__('Products sync in automatically from 1C.')" />
        @endforelse
    </div>

    {{-- Desktop table --}}
    <x-ui.card class="mt-4 hidden overflow-hidden md:block">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Name') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('SKU') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Group') }}</th>
                    <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Price') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Status') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($products as $product)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $product->sku }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $product->group->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right text-slate-900">${{ number_format($product->price, 2) }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :color="$product->is_active ? 'green' : 'slate'">
                                {{ $product->is_active ? __('Active') : __('Inactive') }}
                            </x-ui.badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="toggleActive({{ $product->id }})" class="text-sm font-medium text-brand-600 hover:text-brand-500">
                                {{ $product->is_active ? __('Deactivate') : __('Activate') }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10">
                            <x-ui.empty-state icon="cube" :title="__('No products found')" :description="__('Products sync in automatically from 1C.')" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
