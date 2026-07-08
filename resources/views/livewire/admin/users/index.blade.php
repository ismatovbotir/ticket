<div class="mx-auto max-w-4xl">
    <x-ui.page-header :title="__('Users')">
        <x-slot:actions>
            @unless ($showForm)
                <x-ui.button wire:click="create">
                    <x-icon name="plus" class="size-4" /> {{ __('Add user') }}
                </x-ui.button>
            @endunless
        </x-slot:actions>
    </x-ui.page-header>

    @if ($showForm)
        <form wire:submit="save">
        <x-ui.card class="mt-4 space-y-4 p-5">
            <div>
                <x-ui.label>{{ __('Full name') }}</x-ui.label>
                <x-ui.input wire:model="name" type="text" />
                <x-ui.error for="name" />
            </div>

            <div>
                <x-ui.label>{{ __('Email') }}</x-ui.label>
                <x-ui.input wire:model="email" type="email" />
                <x-ui.error for="email" />
            </div>

            <div>
                <x-ui.label>
                    {{ __('Password') }} @if ($editingId) <span class="font-normal text-slate-400">({{ __('leave blank to keep current') }})</span> @endif
                </x-ui.label>
                <x-ui.input wire:model="password" type="password" />
                <x-ui.error for="password" />
            </div>

            <div>
                <x-ui.label>{{ __('Role') }}</x-ui.label>
                <x-ui.select wire:model.live="role">
                    @foreach ($roles as $roleOption)
                        <option value="{{ $roleOption->value }}">{{ $roleOption->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.error for="role" />
            </div>

            @if ($role === 'operator')
                <div>
                    <x-ui.label>{{ __('Shop') }}</x-ui.label>
                    <x-ui.select wire:model="location_id">
                        <option value="">{{ __('Select a shop...') }}</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }} ({{ $location->code }})</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.error for="location_id" />
                </div>
            @endif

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
        @foreach ($users as $user)
            <x-ui.card class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700">
                            {{ collect(explode(' ', $user->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                        </span>
                        <div>
                            <p class="font-medium text-slate-900">{{ $user->name }}</p>
                            <p class="text-sm text-slate-500">{{ $user->email }}</p>
                            <p class="text-sm text-slate-500">
                                {{ $user->role->label() }}
                                @if ($user->location) &middot; {{ $user->location->name }} @endif
                            </p>
                        </div>
                    </div>
                    @unless ($user->is_active)
                        <x-ui.badge>{{ __('Inactive') }}</x-ui.badge>
                    @endunless
                </div>

                <div class="mt-3 flex gap-4 border-t border-slate-100 pt-3 text-sm font-medium">
                    <button wire:click="edit({{ $user->id }})" class="text-brand-600 hover:text-brand-500">{{ __('Edit') }}</button>
                    <button wire:click="delete({{ $user->id }})" wire:confirm="{{ __('Delete this user?') }}" class="text-red-600 hover:text-red-500">{{ __('Delete') }}</button>
                </div>
            </x-ui.card>
        @endforeach
    </div>

    {{-- Desktop table --}}
    <x-ui.card class="mt-4 hidden overflow-hidden md:block">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Full name') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Email') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Role') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Shop') }}</th>
                    <th class="px-4 py-3 text-left font-medium text-slate-500">{{ __('Status') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700">
                                    {{ collect(explode(' ', $user->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                                </span>
                                <span class="font-medium text-slate-900">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $user->role->label() }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $user->location?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <x-ui.badge :color="$user->is_active ? 'green' : 'slate'">
                                {{ $user->is_active ? __('Active') : __('Inactive') }}
                            </x-ui.badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="edit({{ $user->id }})" class="mr-3 font-medium text-brand-600 hover:text-brand-500">{{ __('Edit') }}</button>
                            <button wire:click="delete({{ $user->id }})" wire:confirm="{{ __('Delete this user?') }}" class="font-medium text-red-600 hover:text-red-500">{{ __('Delete') }}</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-ui.card>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
