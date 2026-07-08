<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? config('app.name') }} &middot; {{ config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        @php
            $navItems = [
                ['label' => __('Dashboard'), 'route' => 'dashboard', 'icon' => 'home'],
                ['label' => __('Orders'), 'route' => 'orders.index', 'icon' => 'clipboard'],
            ];

            $adminNavItems = [
                ['label' => __('Locations'), 'route' => 'admin.locations.index', 'icon' => 'building'],
                ['label' => __('POS'), 'route' => 'admin.pos.index', 'icon' => 'device'],
                ['label' => __('Products'), 'route' => 'admin.products.index', 'icon' => 'cube'],
                ['label' => __('Receipts'), 'route' => 'admin.receipts.index', 'icon' => 'document'],
                ['label' => __('Users'), 'route' => 'admin.users.index', 'icon' => 'users'],
                ['label' => __('Reorder Rules'), 'route' => 'admin.reorder-rules.index', 'icon' => 'sliders'],
            ];

            $initials = collect(explode(' ', auth()->user()?->name ?? ''))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
        @endphp

        <div class="md:flex md:min-h-screen">
            {{-- Desktop sidebar --}}
            <aside class="hidden md:flex md:w-64 md:flex-none md:flex-col md:border-r md:border-slate-200 md:bg-white">
                <div class="flex items-center gap-2.5 px-5 py-5">
                    <x-ui.logo-mark class="size-8 text-sm" />
                    <span class="text-base font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                </div>

                <nav class="flex-1 space-y-0.5 px-3">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'flex items-center gap-2.5 rounded-md px-3 py-2 text-sm font-medium transition',
                                'bg-brand-50 text-brand-700' => request()->routeIs($item['route']),
                                'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs($item['route']),
                            ])
                        >
                            <x-icon :name="$item['icon']" class="size-5 {{ request()->routeIs($item['route']) ? 'text-brand-600' : 'text-slate-400' }}" />
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    @if (auth()->user()?->isAdmin())
                        <div class="px-3 pt-5 pb-1.5 text-xs font-semibold tracking-wider text-slate-400 uppercase">
                            {{ __('Admin') }}
                        </div>

                        @foreach ($adminNavItems as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                @class([
                                    'flex items-center gap-2.5 rounded-md px-3 py-2 text-sm font-medium transition',
                                    'bg-brand-50 text-brand-700' => request()->routeIs($item['route']),
                                    'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs($item['route']),
                                ])
                            >
                                <x-icon :name="$item['icon']" class="size-5 {{ request()->routeIs($item['route']) ? 'text-brand-600' : 'text-slate-400' }}" />
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    @endif
                </nav>

                <div class="border-t border-slate-200 p-3">
                    <div class="flex items-center gap-3 rounded-md px-2 py-2">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700">
                            {{ $initials ?: '?' }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-slate-900">{{ auth()->user()?->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ auth()->user()?->role->label() }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" title="{{ __('Log out') }}" class="flex size-8 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                                <x-icon name="logout" class="size-5" />
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="flex flex-1 flex-col">
                {{-- Mobile top bar --}}
                <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 md:hidden">
                    <div class="flex items-center gap-2">
                        <x-ui.logo-mark class="size-7 text-xs" />
                        <span class="text-base font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                    </div>
                    <a href="{{ route('menu') }}" class="flex size-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100">
                        <x-icon name="menu" class="size-5" />
                    </a>
                </header>

                <main class="flex-1 pb-20 md:pb-0">
                    {{ $slot }}
                </main>

                {{-- Mobile bottom tab bar --}}
                <nav class="fixed inset-x-0 bottom-0 z-10 flex border-t border-slate-200 bg-white/95 backdrop-blur md:hidden">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex flex-1 flex-col items-center gap-1 py-2.5 text-xs font-medium {{ request()->routeIs($item['route']) ? 'text-brand-600' : 'text-slate-400' }}"
                        >
                            <x-icon :name="$item['icon']" class="size-5" />
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    <a
                        href="{{ route('menu') }}"
                        class="flex flex-1 flex-col items-center gap-1 py-2.5 text-xs font-medium {{ request()->routeIs('menu') ? 'text-brand-600' : 'text-slate-400' }}"
                    >
                        <x-icon name="menu" class="size-5" />
                        {{ __('Menu') }}
                    </a>
                </nav>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
