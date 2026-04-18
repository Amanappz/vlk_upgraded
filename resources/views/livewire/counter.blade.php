<div class="flex items-center gap-4 p-4 bg-white rounded-lg shadow">
    <button wire:click="decrement" class="btn-secondary">-</button>
    <span class="text-2xl font-bold">{{ $count }}</span>
    <button wire:click="increment" class="btn-primary">+</button>
</div>
