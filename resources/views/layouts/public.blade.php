{{--
    PUBLIC LAYOUT
    Extends app.blade.php, provides @yield('page-content')
    Navbar and footer are handled by x-public-navbar and x-public-footer
    in each individual view (home.blade.php, get-started.blade.php, etc.)
    so they can customise the navbar section if needed.
    This layout just sets up the base HTML shell.
--}}
@extends('layouts.app')

@section('title', 'Visual Learning Kids')

@section('content')
@php
    {{-- Models available globally for all public views via this layout --}}
    $logo_setting = \App\Models\LogoSetting::first();
    $footer_setting = \App\Models\FooterSetting::first();
@endphp
@yield('page-content')

{{-- Bullhorn audio script shared for all public pages --}}
@push('scripts')
<script>
    var audioElem = '';
    function playSound(path) {
        if (typeof window.Audio === 'function') {
            audioElem = new Audio();
            audioElem.src = path;
            audioElem.play();
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.playWAV').forEach(function(el) {
            el.addEventListener('click', function() {
                var base = document.querySelector('meta[name="base-url"]') ? document.querySelector('meta[name="base-url"]').getAttribute('content') : '/';
                if (!el.classList.contains('playing')) {
                    el.innerHTML = '<img loading="lazy" src="' + base + 'audio/announcement.gif" style="margin-top:-4px;width:48px;height:43px;cursor:pointer;">';
                    playSound(base + 'audio/VisualLearningKidsIntro.wav');
                    el.classList.add('playing');
                    el.classList.remove('paused');
                } else if (el.classList.contains('playing') && audioElem && !audioElem.paused) {
                    el.innerHTML = '<i class="fa fa-bullhorn" style="margin-top:10px;margin-right:10px;font-size:21px;cursor:pointer;"></i>';
                    audioElem.pause();
                    el.classList.remove('playing');
                    el.classList.add('paused');
                }
            });
        });
    });
</script>
@endpush
@endsection
