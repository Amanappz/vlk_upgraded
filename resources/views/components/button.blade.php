@props([
    'type' => 'button',
    'variant' => 'primary',
])

@php
    $variantClasses = [
        'primary'   => 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500',
        'secondary' => 'bg-gray-600 text-white hover:bg-gray-700 focus:ring-gray-500',
        'danger'    => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
        'success'   => 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500',
    ][$variant] ?? 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500';
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 ' . $variantClasses,
    ]) }}
>
    {{ $slot }}
</button>
