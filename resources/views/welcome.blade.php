@extends('layouts.app')

@section('title', 'VLK - Virtual Learning Kit')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-gray-100">
    <div class="max-w-2xl mx-auto text-center">
        <h1 class="text-4xl font-bold text-slate-800 mb-4">VLK Platform</h1>
        <p class="text-lg text-gray-600 mb-8">Virtual Learning Kit — Upgraded</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <x-card title="Tailwind CSS">
                <p class="text-sm text-gray-600">Pre-built static CSS, no CDN, no Vite on server.</p>
            </x-card>

            <x-card title="Alpine.js">
                <div x-data="{ count: 0 }" class="text-center">
                    <button @click="count++" class="btn-primary text-sm">Clicked: <span x-text="count">0</span></button>
                </div>
            </x-card>

            <x-card title="Livewire">
                <livewire:counter />
            </x-card>
        </div>

        <x-alert type="success">
            Milestone 1 verified — Laravel {{ app()->version() }}, Tailwind, Alpine.js, and Livewire are all working.
        </x-alert>
    </div>
</div>
@endsection
