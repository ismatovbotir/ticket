<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">
            <div class="mb-8 flex items-center gap-2.5">
                <x-ui.logo-mark class="size-9 text-base" />
                <span class="text-lg font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
            </div>

            <x-ui.card class="w-full max-w-sm p-6 sm:max-w-md sm:p-8">
                {{ $slot }}
            </x-ui.card>
        </div>

        @livewireScripts
    </body>
</html>
