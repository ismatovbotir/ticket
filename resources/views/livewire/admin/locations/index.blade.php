<div class="mx-auto max-w-4xl">
    <x-ui.page-header :title="__('Locations')" :subtitle="__('Shops and the central warehouse. Assign the 1C location ID here so product syncs can match stock to the right shop.')">
        <x-slot:actions>
            @unless ($showForm)
                <x-ui.button wire:click="create">
                    <x-icon name="plus" class="size-4" /> {{ __('Add location') }}
                </x-ui.button>
            @endunless
        </x-slot:actions>
    </x-ui.page-header>

    @if ($showForm)
        <form wire:submit="save">
        <x-ui.card class="mt-4 space-y-4 p-5">
            <div>
                <x-ui.label>{{ __('Name') }}</x-ui.label>
                <x-ui.input wire:model="name" type="text" />
                <x-ui.error for="name" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-ui.label>{{ __('Code') }}</x-ui.label>
                    <x-ui.input wire:model="code" type="text" />
                    <x-ui.error for="code" />
                </div>

                <div>
                    <x-ui.label>{{ __('Type') }}</x-ui.label>
                    <x-ui.select wire:model="type">
                        @foreach ($types as $typeOption)
                            <option value="{{ $typeOption->value }}">{{ $typeOption->label() }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.error for="type" />
                </div>
            </div>

            <div>
                <x-ui.label>{{ __('1C location ID') }}</x-ui.label>
                <x-ui.input wire:model="one_c_id" type="text" placeholder="{{ __('Matches the location_one_c_id 1C sends in product syncs') }}" />
                <x-ui.error for="one_c_id" />
            </div>

            <div>
                <x-ui.label>{{ __('Address') }}</x-ui.label>
                <x-ui.input wire:model="address" type="text" />
                <x-ui.error for="address" />
            </div>

            <div>
                <x-ui.label>{{ __('Phone') }}</x-ui.label>
                <x-ui.input wire:model="phone" type="text" />
                <x-ui.error for="phone" />
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input wire:model="is_active" type="checkbox" class="rounded border-slate-300 text-brand-600 focus:ring-brand-600">
                {{ __('Active') }}
            </label>

            <div class="flex gap-2 border-t border-slate-100 pt-4">
                <x-ui.button type="submit">{{ __('Save') }}</x-ui.button>
                <x-ui.button type="button" variant="secondary" wire:click="cancel">{{ __('Cancel') }}</x-ui.button>
            </div>
        </x-ui.card>
        </form>
    @endif

    {{-- Mobile card list --}}
    <div class="mt-4 space-y-3 md:hidden">
        @foreach ($locations as $location)
            <x-ui.card class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-medium text-slate-900">{{ $location->name }}</p>
                        <p class="text-sm text-slate-500">{{ $location->code }} &middot; {{ $location->type->label() }}</p>
                        @if ($location->one_c_id)
                            <p class="text-sm text-slate-500">1C: {{ $location->one_c_id }}</p>
                        @endif
                    </div>
                    <x-ui.badge :color="$location->is_active ? 'green' : 'slate'">
                        {{ $location->is_active ? __('Active') : __('Inactive') }}
                    </x-ui.badge>
                </div>

                <div class="mt-3 border-t border-slate-100 pt-3 text-sm font-medium">
                    <button wire:click="edit({{ $location->id }})" class="text-brand-600 hover:text-brand-500">{{ __('Edit') }}</button>
                </div>
            </x-ui.card>
        @endforeach
    </div>

    {{-- Desktop table --}}
    <x-ui.card class="mt-4 hidden overflow-hidden md:block">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Name') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Code') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Type') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('1C ID') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Status') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($locations as $location)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $location->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $location->code }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $location->type->label() }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $location->one_c_id ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :color="$location->is_active ? 'green' : 'slate'">
                                {{ $location->is_active ? __('Active') : __('Inactive') }}
                            </x-ui.badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="edit({{ $location->id }})" class="font-medium text-brand-600 hover:text-brand-500">{{ __('Edit') }}</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4">
        {{ $locations->links() }}
    </div>
</div>
