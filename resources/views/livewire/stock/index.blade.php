<div class="mx-auto max-w-4xl">
    <x-ui.page-header :title="__('Stock')" />

    @if ($isOperator)
        <div class="mt-4 flex gap-1 border-b border-slate-200">
            <button
                wire:click="switchTab('mine')"
                class="border-b-2 px-3 py-2 text-sm font-medium {{ $tab === 'mine' ? 'border-brand-600 text-brand-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}"
            >
                {{ __('My Shop') }}
            </button>
            <button
                wire:click="switchTab('others')"
                class="border-b-2 px-3 py-2 text-sm font-medium {{ $tab === 'others' ? 'border-brand-600 text-brand-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}"
            >
                {{ __('Other Shops') }}
            </button>
        </div>
    @endif

    @if (! $isOperator || $tab === 'others')
        <div class="mt-4">
            <x-ui.select wire:model.live="locationId" class="sm:w-64">
                <option value="">{{ __('All shops') }}</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}">{{ $location->name }} ({{ $location->code }})</option>
                @endforeach
            </x-ui.select>
        </div>
    @endif

    {{-- Mobile card list --}}
    <div class="mt-4 space-y-3 md:hidden">
        @forelse ($stocks as $stock)
            <x-ui.card class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-medium text-slate-900">{{ $stock->product->name }}</p>
                        <p class="text-sm text-slate-500">{{ $stock->location->name }} &middot; {{ $stock->product->sku }}</p>
                    </div>

                    @if ($adjustingStockId === $stock->id)
                        <input wire:model="newQuantity" type="number" step="0.001" class="w-20 rounded-md border-0 px-2 py-1 text-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600">
                    @else
                        <p class="font-medium text-slate-900">{{ $stock->quantity }}</p>
                    @endif
                </div>

                @can('update', $stock)
                    <div class="mt-3 border-t border-slate-100 pt-3 text-sm font-medium">
                        @if ($adjustingStockId === $stock->id)
                            <button wire:click="saveAdjust" class="mr-3 text-brand-600 hover:text-brand-500">{{ __('Save') }}</button>
                            <button wire:click="cancelAdjust" class="text-slate-500">{{ __('Cancel') }}</button>
                        @else
                            <button wire:click="startAdjust({{ $stock->id }}, '{{ $stock->quantity }}')" class="text-brand-600 hover:text-brand-500">{{ __('Adjust') }}</button>
                        @endif
                    </div>
                @endcan
            </x-ui.card>
        @empty
            <x-ui.empty-state icon="archive" :title="__('No stock records found')" />
        @endforelse
    </div>

    {{-- Desktop table --}}
    <x-ui.card class="mt-4 hidden overflow-hidden md:block">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Shop') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Product') }}</th>
                    <th class="px-4 py-3 text-right font-medium text-slate-500">{{ __('Quantity') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($stocks as $stock)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-slate-900">{{ $stock->location->name }}</td>
                        <td class="px-4 py-3 text-slate-900">{{ $stock->product->name }} <span class="text-slate-400">({{ $stock->product->sku }})</span></td>
                        <td class="px-4 py-3 text-right text-slate-900">
                            @if ($adjustingStockId === $stock->id)
                                <input wire:model="newQuantity" type="number" step="0.001" class="w-24 rounded-md border-0 px-2 py-1 text-right text-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-brand-600">
                            @else
                                {{ $stock->quantity }}
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @can('update', $stock)
                                @if ($adjustingStockId === $stock->id)
                                    <button wire:click="saveAdjust" class="mr-3 font-medium text-brand-600 hover:text-brand-500">{{ __('Save') }}</button>
                                    <button wire:click="cancelAdjust" class="font-medium text-slate-500">{{ __('Cancel') }}</button>
                                @else
                                    <button wire:click="startAdjust({{ $stock->id }}, '{{ $stock->quantity }}')" class="font-medium text-brand-600 hover:text-brand-500">{{ __('Adjust') }}</button>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10">
                            <x-ui.empty-state icon="archive" :title="__('No stock records found')" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4">
        {{ $stocks->links() }}
    </div>
</div>
