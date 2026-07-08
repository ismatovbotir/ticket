<div class="mx-auto max-w-4xl">
    <x-ui.page-header :title="__('Reorder Rules')" :subtitle="__(\"Synced from 1C — used as a fallback suggestion basis when a shop/product doesn't have enough sales history yet.\")" />

    <div class="mt-4">
        <x-ui.input wire:model.live.debounce.300ms="search" type="search" placeholder="{{ __('Search by shop or product...') }}" />
    </div>

    {{-- Mobile card list --}}
    <div class="mt-4 space-y-3 md:hidden">
        @forelse ($rules as $rule)
            <x-ui.card class="p-4">
                <p class="font-medium text-slate-900">{{ $rule->product->name }}</p>
                <p class="text-sm text-slate-500">{{ $rule->location->name }}</p>
                <p class="mt-1 text-sm text-slate-700">{{ __('Min') }} {{ $rule->min_quantity }} &middot; {{ __('Max') }} {{ $rule->max_quantity }}</p>
            </x-ui.card>
        @empty
            <x-ui.empty-state icon="sliders" :title="__('No reorder rules yet')" :description="__(\"These populate automatically once 1C syncs min/max settings for a shop's products.\")" />
        @endforelse
    </div>

    {{-- Desktop table --}}
    <x-ui.card class="mt-4 hidden overflow-hidden md:block">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Shop') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Product') }}</th>
                    <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Min') }}</th>
                    <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Max') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($rules as $rule)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-slate-900">{{ $rule->location->name }}</td>
                        <td class="px-4 py-3 text-slate-900">{{ $rule->product->name }}</td>
                        <td class="px-4 py-3 text-right text-slate-700">{{ $rule->min_quantity }}</td>
                        <td class="px-4 py-3 text-right text-slate-700">{{ $rule->max_quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10">
                            <x-ui.empty-state icon="sliders" :title="__('No reorder rules yet')" :description="__(\"These populate automatically once 1C syncs min/max settings for a shop's products.\")" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4">
        {{ $rules->links() }}
    </div>
</div>
