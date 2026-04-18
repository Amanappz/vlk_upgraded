@props([
    'href' => '#',
    'active' => false,
])

@php
    $classes = $active
        ? 'flex items-center gap-3 rounded-md bg-blue-700 px-3 py-2 text-sm font-medium text-white'
        : 'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-slate-700 hover:text-white transition duration-150 ease-in-out';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
