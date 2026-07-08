@props(['label', 'value', 'icon' => 'cube'])

<x-ui.card class="p-5">
    <div class="flex items-center gap-3">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
            <x-icon :name="$icon" class="size-5" />
        </span>
        <div>
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="text-xl font-semibold tracking-tight text-slate-900">{{ $value }}</p>
        </div>
    </div>
</x-ui.card>
