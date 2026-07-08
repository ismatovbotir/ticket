<div>
    <h1 class="mb-1 text-xl font-semibold tracking-tight text-slate-900">{{ __('Sign in') }}</h1>
    <p class="mb-6 text-sm text-slate-500">{{ __('Welcome back. Enter your credentials to continue.') }}</p>

    <form wire:submit="authenticate" class="flex flex-col gap-4">
        <div>
            <x-ui.label for="email">{{ __('Email') }}</x-ui.label>
            <x-ui.input
                wire:model="email"
                id="email"
                type="email"
                autofocus
                autocomplete="username"
            />
            <x-ui.error for="email" />
        </div>

        <div>
            <x-ui.label for="password">{{ __('Password') }}</x-ui.label>
            <x-ui.input
                wire:model="password"
                id="password"
                type="password"
                autocomplete="current-password"
            />
            <x-ui.error for="password" />
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input wire:model="remember" type="checkbox" class="rounded border-slate-300 text-brand-600 focus:ring-brand-600">
            {{ __('Remember me') }}
        </label>

        <x-ui.button type="submit" class="w-full">
            <span wire:loading.remove wire:target="authenticate">{{ __('Sign in') }}</span>
            <span wire:loading wire:target="authenticate">{{ __('Signing in...') }}</span>
        </x-ui.button>
    </form>
</div>
