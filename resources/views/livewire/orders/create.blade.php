<div class="mx-auto max-w-2xl">
    <x-ui.page-header :title="__('New order')" />

    <form wire:submit="save" class="mt-4 space-y-4">
        @if ($shops->isNotEmpty())
            <x-ui.card class="p-5">
                <x-ui.label>{{ __('Shop') }}</x-ui.label>
                <x-ui.select wire:model.live="destinationLocationId">
                    <option value="">{{ __('Select a shop...') }}</option>
                    @foreach ($shops as $shop)
                        <option value="{{ $shop->id }}">{{ $shop->name }} ({{ $shop->code }})</option>
                    @endforeach
                </x-ui.select>
                <x-ui.error for="destinationLocationId" />
            </x-ui.card>
        @endif

        <div>
            <x-ui.label>{{ __('Items') }}</x-ui.label>

            <div class="space-y-3">
                @foreach ($items as $index => $item)
                    <x-ui.card class="flex items-start gap-2 p-3">
                        <div class="flex flex-1 flex-wrap items-start gap-2">
                            <div class="min-w-[12rem] flex-1">
                                <x-ui.select wire:model.live="items.{{ $index }}.product_id">
                                    <option value="">{{ __('Select a product...') }}</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</option>
                                    @endforeach
                                </x-ui.select>
                                <x-ui.error :for="'items.'.$index.'.product_id'" />

                                @isset($suggestions[$index])
                                    <p class="mt-1.5 text-xs text-slate-500">
                                        {{ __('Suggested') }} <span class="font-medium text-slate-700">{{ round($suggestions[$index]['quantity'], 3) }}</span>
                                        ({{ $suggestions[$index]['basis'] === 'velocity' ? __('based on sales') : ($suggestions[$index]['basis'] === 'threshold' ? __('based on min/max rule') : __('no data yet')) }})
                                        <button type="button" wire:click="useSuggestedQuantity({{ $index }})" class="font-medium text-brand-600 hover:text-brand-500">
                                            {{ __('Use') }}
                                        </button>
                                    </p>
                                @endisset
                            </div>

                            <div class="w-28">
                                <x-ui.input
                                    wire:model="items.{{ $index }}.quantity"
                                    type="number"
                                    step="0.001"
                                    placeholder="{{ __('Qty') }}"
                                />
                                <x-ui.error :for="'items.'.$index.'.quantity'" />
                            </div>
                        </div>

                        @if (count($items) > 1)
                            <button type="button" wire:click="removeItem({{ $index }})" class="mt-2 text-sm font-medium text-red-600 hover:text-red-500">
                                {{ __('Remove') }}
                            </button>
                        @endif
                    </x-ui.card>
                @endforeach
            </div>

            <button type="button" wire:click="addItem" class="mt-3 flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-500">
                <x-icon name="plus" class="size-4" /> {{ __('Add item') }}
            </button>
        </div>

        <div>
            <x-ui.label>{{ __('Notes') }}</x-ui.label>
            <x-ui.textarea wire:model="notes" rows="3" />
        </div>

        <x-ui.button type="submit">{{ __('Submit order') }}</x-ui.button>
    </form>
</div>
