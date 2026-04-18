@props([
    'type' => 'info',
])

@php
    $typeClasses = [
        'success' => 'border-green-400 bg-green-50 text-green-800',
        'error'   => 'border-red-400 bg-red-50 text-red-800',
        'warning' => 'border-yellow-400 bg-yellow-50 text-yellow-800',
        'info'    => 'border-blue-400 bg-blue-50 text-blue-800',
    ][$type] ?? 'border-blue-400 bg-blue-50 text-blue-800';

    $closeButtonClasses = [
        'success' => 'text-green-500 hover:bg-green-100 focus:ring-green-600',
        'error'   => 'text-red-500 hover:bg-red-100 focus:ring-red-600',
        'warning' => 'text-yellow-500 hover:bg-yellow-100 focus:ring-yellow-600',
        'info'    => 'text-blue-500 hover:bg-blue-100 focus:ring-blue-600',
    ][$type] ?? 'text-blue-500 hover:bg-blue-100 focus:ring-blue-600';
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-1"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-1"
    {{ $attributes->merge(['class' => 'flex items-start justify-between rounded-md border-l-4 p-4 ' . $typeClasses]) }}
>
    <div class="text-sm">
        {{ $slot }}
    </div>

    <button
        type="button"
        @click="show = false"
        class="ml-4 inline-flex flex-shrink-0 rounded-md p-1 focus:outline-none focus:ring-2 focus:ring-offset-2 {{ $closeButtonClasses }}"
    >
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
