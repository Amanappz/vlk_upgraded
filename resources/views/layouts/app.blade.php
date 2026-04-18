<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ asset('/') }}">
    <title>@yield('title', 'Visual Learning Kids')</title>
    <link rel="icon" href="{{ asset('assets/dist/img/logo.svg') }}">
    {{-- Google Font: Nanum Gothic --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nanum+Gothic:wght@400;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    {{-- Font Awesome 4.7.0 (public pages) + Font Awesome 5 (admin/plugins) --}}
    <link href="{{ asset('css/font-awesome/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    @livewireStyles
    {{-- Alpine.js is bundled with Livewire 4 — no separate load needed --}}
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="min-h-screen bg-gray-100 font-['Nanum_Gothic',sans-serif] text-[#262626] antialiased">
    @yield('content')

    @livewireScripts
    @stack('scripts')
</body>
</html>
