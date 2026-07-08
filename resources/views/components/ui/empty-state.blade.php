@props(['icon' => 'cube', 'title', 'description' => null])

<div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 px-6 py-12 text-center">
    <span class="flex size-11 items-center justify-center rounded-full bg-slate-100 text-slate-400">
        <x-icon :name="$icon" class="size-5" />
    </span>
    <p class="mt-3 text-sm font-medium text-slate-900">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
    @endif
</div>
