@extends('layouts.app')

@section('title', 'Visual Learning Kids')

@section('content')
@php
    $logo_setting = \App\Models\LogoSetting::first();
    $footer_setting = \App\Models\FooterSetting::first();
@endphp

{{-- Overlay spinner (matches old master.blade.php) --}}
<div id="overlay" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black/50">
    <div class="cv-spinner">
        <span class="spinner"></span>
    </div>
</div>

<div class="w-full overflow-x-hidden">
    {{-- Fixed-top Navbar inside container > row (matches old master.blade.php exactly) --}}
    @if(!request()->is('*watch*') && !request()->is('*live-mode*') && !request()->is('*live-assignment*'))
    <div class="fixed top-0 left-0 right-0 z-50 bg-white" style="padding-bottom: 7px;">
        <div class="container mx-auto px-[15px]">
            <div class="flex flex-wrap">
                <div class="w-full pr-0">
                    <nav class="flex items-center justify-between py-[1rem] bg-white">
                        {{-- Brand Logo --}}
                        @php
                            $url = '/';
                        @endphp
                        <a class="flex-shrink-0" href="{{ url($url) }}">
                            @if(isset($logo_setting) && $logo_setting->image)
                                <img loading="lazy" src="{{ asset('assets/dist/img') }}/{{ $logo_setting->image }}" class="w-[120px] max-[575px]:w-[100px] max-[1200px]:w-[100px] min-[1201px]:w-[120px]">
                            @else
                                <img loading="lazy" src="{{ asset('assets/dist/img/logo.svg') }}" class="w-[120px] max-[575px]:w-[100px] max-[1200px]:w-[100px] min-[1201px]:w-[120px]">
                            @endif
                        </a>

                        {{-- Mobile Toggle --}}
                        <button class="lg:hidden inline-flex items-center justify-center p-2 border border-[#ddd] rounded text-[#262626]" type="button" onclick="document.getElementById('guestNavbarNav').classList.toggle('hidden')">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>

                        {{-- Guest Nav Links --}}
                        <div id="guestNavbarNav" class="hidden lg:flex lg:items-center lg:ml-auto">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:ml-auto">
                                <span class="playWAV cursor-pointer">
                                    <i class="fa fa-bullhorn" style="margin-top: 10px; margin-right: 10px; font-size: 21px; cursor: pointer;"></i>
                                </span>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" href="{{ url('blogs') }}">Our Clients</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" href="#">open class</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" href="{{ url('reviews') }}">Reviews</a>
                                <a class="block py-[8px] px-[8px] bg-[#22C284] text-white text-center w-[114px] font-['Nanum_Gothic',sans-serif] font-[600] text-[14px] uppercase rounded transition duration-200 hover:opacity-90" href="{{ url('get-started') }}">log in</a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    {{-- Page push spacer (matches old .page_push height: 90px) --}}
    <div class="h-[90px]"></div>
    @endif

    {{-- Login Section (matches old login_section structure exactly) --}}
    <section class="py-[3rem] mt-[1.5rem] md:mt-[1rem]" style="font-family: 'Nanum Gothic', sans-serif;">
        <div class="container-fluid mx-auto px-[15px]">
            <div class="max-w-[48rem] min-[768px]:max-w-[50rem] min-[992px]:max-w-[50rem] min-[1201px]:max-w-[48rem] mx-auto">
                <div class="flex flex-wrap items-center mx-0 bg-[#22C284] rounded-[.45rem]">
                    {{-- Green Left Panel with Image (login_image_holder) --}}
                    <div class="hidden sm:block sm:w-5/12 md:w-4/12 px-0">
                        <img loading="lazy" src="{{ asset('assets/dist/img/' . (View::hasSection('auth-image') ? View::getSection('auth-image') : 'Teacher-login@2x.png')) }}" class="w-full h-auto">
                    </div>

                    {{-- Right Panel with Form (login_form_holder) --}}
                    <div class="w-full sm:w-7/12 md:w-8/12 bg-[#F2F2F1] rounded-r-[.45rem] py-[1rem] px-[1.5rem] md:px-[2.5rem]">
                        @yield('guest-content')
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer (matches old footer.blade.php exactly) --}}
    @if(!request()->is('*watch*') && !request()->is('*live-mode*') && !request()->is('*live-assignment*'))
    <footer>
        {{-- Upper Footer: bg #D2D2D2, py-5 (3rem) --}}
        <section class="bg-[#D2D2D2] py-[3rem]">
            <div class="container mx-auto px-[15px]">
                <div class="flex flex-wrap">
                    {{-- First footer group --}}
                    <div class="w-full md:w-4/12 sm:w-6/12 pl-[3rem] md:pl-0">
                        <div>
                            @php
                                $footer_url = '/';
                            @endphp
                            <a href="{{ url($footer_url) }}">
                                @if(isset($logo_setting) && $logo_setting->image)
                                    <img loading="lazy" src="{{ asset('assets/dist/img') }}/{{ $logo_setting->image }}">
                                @else
                                    <img loading="lazy" src="{{ asset('assets/dist/img/logo.svg') }}">
                                @endif
                            </a>
                            @if(isset($footer_setting))
                                <div class="mt-[1rem] text-[16px] text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600]">
                                    {!! html_entity_decode($footer_setting->value) !!}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Second footer group (Resources) --}}
                    <div class="w-full md:w-4/12 sm:w-6/12 md:pl-[1.5rem] lg:pl-[3rem] mt-[1.5rem] md:mt-0">
                        <div>
                            <h3 class="text-[20px] text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] mb-[2px] pl-[38px]">Resources</h3>
                            <span class="block h-[1px] w-[92px] bg-[#262626] ml-[38px] mb-[15px]"></span>
                            <ul class="list-none">
                                <li class="mb-[5px]"><a href="{{ url('about-us') }}" class="no-underline text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500] transition duration-200 hover:text-[#22C284]">About Us</a></li>
                                <li class="mb-[5px]"><a href="{{ url('blogs') }}" class="no-underline text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500] transition duration-200 hover:text-[#22C284]">Blogs</a></li>
                                <li class="mb-[5px]"><a href="{{ url('contact-us') }}" class="no-underline text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500] transition duration-200 hover:text-[#22C284]">Contact Us</a></li>
                                <li class="mb-[5px]"><a href="#" class="no-underline text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500] transition duration-200 hover:text-[#22C284]">FAQ'S</a></li>
                                <li class="mb-[5px]"><a href="https://www.youtube.com/t/terms" target="_blank" class="no-underline text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500] transition duration-200 hover:text-[#22C284]">Youtube Terms of Services</a></li>
                                <li class="mb-[5px]"><a href="https://policies.google.com/privacy" target="_blank" class="no-underline text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500] transition duration-200 hover:text-[#22C284]">Google Privacy Policy</a></li>
                                <li class="mb-[5px]"><a href="{{ url('privacy-policy') }}" target="_blank" class="no-underline text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500] transition duration-200 hover:text-[#22C284]">VLK Privacy Policy</a></li>
                            </ul>
                        </div>
                    </div>

                    {{-- Third footer group (Follow Us On) --}}
                    <div class="w-full md:w-4/12 sm:w-12/12 md:pl-[1.5rem] lg:pl-[3rem] pl-[3rem] mt-[1.5rem] md:mt-0">
                        <div>
                            <h3 class="text-[20px] text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] mb-[2px]">Follow Us On</h3>
                            <span class="block h-[1px] w-[124px] bg-[#262626] mb-[15px]"></span>
                            <div class="flex items-center mt-[1.5rem]">
                                <a href="https://www.facebook.com/VisualLearningKids" target="_blank" class="w-[34px] h-[34px] transition duration-200">
                                    <img loading="lazy" src="{{ asset('assets/dist/img/facebook.svg') }}" class="w-full h-full">
                                </a>
                                <a href="https://www.instagram.com/kidsvisuallearning/" target="_blank" class="w-[34px] h-[34px] ml-[0.5rem] transition duration-200">
                                    <img loading="lazy" src="{{ asset('assets/dist/img/instagram.svg') }}" class="w-full h-full">
                                </a>
                                <a href="https://www.linkedin.com/in/arles-carballo-a18775210/" target="_blank" class="w-[34px] h-[34px] ml-[0.5rem] transition duration-200">
                                    <img loading="lazy" src="{{ asset('assets/dist/img/linkedin.svg') }}" class="w-full h-full">
                                </a>
                                <a href="https://twitter.com/KidsVisual" target="_blank" class="w-[34px] h-[34px] ml-[0.5rem] transition duration-200">
                                    <img loading="lazy" src="{{ asset('assets/dist/img/twitter.svg') }}" class="w-full h-full">
                                </a>
                            </div>
                            <p class="mb-0 mt-[1rem] text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600]">
                                <a href="mailto:visuallearningkids@gmail.com">visuallearningkids@gmail.com</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Lower Footer: bg #C8C8C8, py-3 (1rem) --}}
        <section class="bg-[#C8C8C8] py-[1rem]">
            <div class="container mx-auto px-[15px]">
                <p class="mb-0 text-center text-[#262626] text-[14px] font-[600]">
                    Copyright@2022 <a href="{{ url($footer_url) }}">VisualLearningKids.</a> <span>All rights reserved (Video process is patent pending)</span>
                </p>
            </div>
        </section>
    </footer>
    @endif
</div>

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
        var playWAVElements = document.querySelectorAll('.playWAV');
        playWAVElements.forEach(function(el) {
            el.addEventListener('click', function() {
                var base_path = document.querySelector('meta[name="base-url"]').getAttribute('content');
                if (!el.classList.contains('playing')) {
                    var html = '<img loading="lazy" src="' + base_path + 'audio/announcement.gif" style="margin-top: -4px;width:48px;height:43px;cursor: pointer;">';
                    playSound(base_path + 'audio/VisualLearningKidsIntro.wav');
                    el.innerHTML = html;
                    el.classList.remove('paused');
                    el.classList.add('playing');
                } else if (el.classList.contains('playing') && !audioElem.paused) {
                    var html = '<i class="fa fa-bullhorn" style="margin-top: 10px;margin-right: 10px;font-size: 21px;cursor: pointer;"></i>';
                    el.innerHTML = html;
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
