<div class="mx-auto max-w-4xl">
    <x-ui.page-header :title="__('POS Terminals')" :subtitle="__('Each register has its own bearer token for the receipt-ingestion API.')">
        <x-slot:actions>
            @unless ($showForm)
                <x-ui.button wire:click="create">
                    <x-icon name="plus" class="size-4" /> {{ __('Add terminal') }}
                </x-ui.button>
            @endunless
        </x-slot:actions>
    </x-ui.page-header>

    @if ($issuedToken !== '')
        <x-ui.card class="mt-4 border-amber-200 bg-amber-50 p-4">
            <p class="text-sm font-medium text-amber-900">{{ __("New API token — copy it now, it won't be shown again:") }}</p>
            <code class="mt-2 block break-all rounded-md bg-white px-3 py-2 text-sm text-slate-900 ring-1 ring-inset ring-amber-200">{{ $issuedToken }}</code>
            <button wire:click="$set('issuedToken', '')" class="mt-2 text-sm font-medium text-amber-800 hover:text-amber-900">{{ __('Dismiss') }}</button>
        </x-ui.card>
    @endif

    @if ($showForm)
        <form wire:submit="save">
        <x-ui.card class="mt-4 space-y-4 p-5">
            <div>
                <x-ui.label>{{ __('Location') }}</x-ui.label>
                <x-ui.select wire:model="location_id">
                    <option value="">{{ __('Select a location...') }}</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}">{{ $location->name }} ({{ $location->code }})</option>
                    @endforeach
                </x-ui.select>
                <x-ui.error for="location_id" />
            </div>

            <div>
                <x-ui.label>{{ __('Name') }}</x-ui.label>
                <x-ui.input wire:model="name" type="text" placeholder="{{ __('e.g. Register 1') }}" />
                <x-ui.error for="name" />
            </div>

            <div>
                <x-ui.label>{{ __('Code') }}</x-ui.label>
                <x-ui.input wire:model="code" type="text" />
                <x-ui.error for="code" />
            </div>

            <div class="flex gap-2 border-t border-slate-100 pt-4">
                <x-ui.button type="submit">{{ __('Save') }}</x-ui.button>
                <x-ui.button type="button" variant="secondary" wire:click="cancel">{{ __('Cancel') }}</x-ui.button>
            </div>
        </x-ui.card>
        </form>
    @endif

    {{-- Mobile card list --}}
    <div class="mt-4 space-y-3 md:hidden">
        @foreach ($terminals as $pos)
            <x-ui.card class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-medium text-slate-900">{{ $pos->name }}</p>
                        <p class="text-sm text-slate-500">{{ $pos->location->name }} &middot; {{ $pos->code }}</p>
                    </div>
                    <x-ui.badge :color="$pos->is_active ? 'green' : 'slate'">
                        {{ $pos->is_active ? __('Active') : __('Inactive') }}
                    </x-ui.badge>
                </div>

                <div class="mt-3 flex gap-4 border-t border-slate-100 pt-3 text-sm font-medium">
                    <button wire:click="issueToken({{ $pos->id }})" class="text-brand-600 hover:text-brand-500">{{ __('Issue new token') }}</button>
                    <button wire:click="toggleActive({{ $pos->id }})" class="text-slate-600 hover:text-slate-900">
                        {{ $pos->is_active ? __('Deactivate') : __('Activate') }}
                    </button>
                </div>
            </x-ui.card>
        @endforeach
    </div>

    {{-- Desktop table --}}
    <x-ui.card class="mt-4 hidden overflow-hidden md:block">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Location') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Name') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Code') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Status') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($terminals as $pos)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-slate-900">{{ $pos->location->name }}</td>
                        <td class="px-4 py-3 text-slate-900">{{ $pos->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $pos->code }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :color="$pos->is_active ? 'green' : 'slate'">
                                {{ $pos->is_active ? __('Active') : __('Inactive') }}
                            </x-ui.badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="issueToken({{ $pos->id }})" class="mr-3 font-medium text-brand-600 hover:text-brand-500">{{ __('Issue new token') }}</button>
                            <button wire:click="toggleActive({{ $pos->id }})" class="font-medium text-slate-600 hover:text-slate-900">
                                {{ $pos->is_active ? __('Deactivate') : __('Activate') }}
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4">
        {{ $terminals->links() }}
    </div>
</div>
