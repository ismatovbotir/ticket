@props(['variant' => 'primary', 'tag' => 'button'])

@php
    $base = 'inline-flex items-center justify-center gap-1.5 rounded-md px-3.5 py-2 text-sm font-semibold shadow-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none';

    $variants = [
        'primary' => 'bg-brand-600 text-white hover:bg-brand-500 focus-visible:ring-brand-600',
        'secondary' => 'bg-white text-slate-700 ring-1 ring-inset ring-slate-300 hover:bg-slate-50 focus-visible:ring-brand-600 shadow-none',
        'danger' => 'bg-white text-red-600 ring-1 ring-inset ring-red-200 hover:bg-red-50 focus-visible:ring-red-600 shadow-none',
        'danger-solid' => 'bg-red-600 text-white hover:bg-red-500 focus-visible:ring-red-600',
        'ghost' => 'text-slate-600 hover:bg-slate-100 shadow-none',
    ];
@endphp

<{{ $tag }} {{ $attributes->merge(['class' => $base.' '.($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</{{ $tag }}>
