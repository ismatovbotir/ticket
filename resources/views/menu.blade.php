<x-layouts.app :title="__('Menu')">
    <div class="mx-auto max-w-2xl px-4 py-6">
        <x-ui.page-header :title="__('Menu')" />

        <x-ui.card class="mt-4 divide-y divide-slate-200 overflow-hidden">
            @if (auth()->user()?->isAdmin())
                <a href="{{ route('admin.locations.index') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <x-icon name="building" class="size-5 text-slate-400" /> {{ __('Locations') }}
                </a>
                <a href="{{ route('admin.pos.index') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <x-icon name="device" class="size-5 text-slate-400" /> {{ __('POS') }}
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <x-icon name="cube" class="size-5 text-slate-400" /> {{ __('Products') }}
                </a>
                <a href="{{ route('admin.receipts.index') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <x-icon name="document" class="size-5 text-slate-400" /> {{ __('Receipts') }}
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <x-icon name="users" class="size-5 text-slate-400" /> {{ __('Users') }}
                </a>
                <a href="{{ route('admin.reorder-rules.index') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <x-icon name="sliders" class="size-5 text-slate-400" /> {{ __('Reorder Rules') }}
                </a>
            @endif

            <div class="flex items-center gap-3 px-4 py-3.5">
                <span class="flex size-8 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700">
                    {{ collect(explode(' ', auth()->user()?->name ?? ''))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                </span>
                <div>
                    <p class="text-sm font-medium text-slate-900">{{ auth()->user()?->name }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()?->role->label() }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 px-4 py-3.5 text-left text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <x-icon name="logout" class="size-5 text-slate-400" /> {{ __('Log out') }}
                </button>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
