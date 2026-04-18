@props([
    'title' => '',
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'rounded-lg bg-white shadow']) }}>
    @if($title)
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
        </div>
    @endif

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>
</div>
