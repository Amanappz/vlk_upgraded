@extends('layouts.app')

@section('title', 'Visual Learning Kids | Student')

@section('content')
@php
    $logo_setting = \App\Models\LogoSetting::first();
    $footer_setting = \App\Models\FooterSetting::first();
@endphp

<div class="w-full overflow-x-hidden">
    {{-- Fixed-top Navbar (matches old master.blade.php + student navbar exactly) --}}
    @if(!request()->is('student/assignment/*') && !request()->is('student/live/*') && !request()->is('*watch*') && !request()->is('*live-mode*') && !request()->is('*live-assignment*'))
    <div class="fixed top-0 left-0 right-0 z-50 bg-white" style="padding-bottom: 7px;">
        <div class="container mx-auto px-[15px]">
            <div class="flex flex-wrap">
                <div class="w-full pr-0">
                    <nav class="flex flex-wrap items-center justify-between py-[1rem] bg-white">
                        {{-- Brand Logo --}}
                        <a class="flex-shrink-0" href="{{ url('student/home') }}">
                            @if(isset($logo_setting) && $logo_setting->image)
                                <img loading="lazy" src="{{ asset('assets/dist/img') }}/{{ $logo_setting->image }}" class="w-[120px] max-[575px]:w-[100px] max-[1200px]:w-[100px] min-[1201px]:w-[120px]">
                            @else
                                <img loading="lazy" src="{{ asset('assets/dist/img/logo.svg') }}" class="w-[120px] max-[575px]:w-[100px] max-[1200px]:w-[100px] min-[1201px]:w-[120px]">
                            @endif
                        </a>

                        {{-- Mobile Toggle --}}
                        <button class="lg:hidden inline-flex items-center justify-center p-2 border border-[#ddd] rounded text-[#262626]" type="button" onclick="document.getElementById('studentNavbarNav').classList.toggle('hidden')">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>

                        {{-- Student Nav Links (matches old navbar.blade.php role==2) --}}
                        <div id="studentNavbarNav" class="hidden lg:flex lg:items-center lg:ml-auto">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:ml-auto text-center">
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" href="#">Home</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" href="{{ url('student/my-classes') }}">My Classes</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" target="_blank" href="https://keycloak.cloudlabslearning.com/auth/realms/cloudlabs/protocol/openid-connect/auth?client_id=cloudlabs-platform&redirect_uri=https%3A%2F%2Fplatform.cloudlabs.us%2F&state=8f776534-aa00-48f2-80ee-dadb2f6db765&response_mode=fragment&response_type=code&scope=openid&nonce=260e62f4-8f95-4a92-865d-ed64827dc286&kc_idp_hint=google">CloudLabs Google</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" target="_blank" href="https://keycloak.cloudlabslearning.com/auth/realms/cloudlabs/protocol/openid-connect/auth?client_id=cloudlabs-platform&redirect_uri=https%3A%2F%2Fplatform.cloudlabs.us%2F&state=8f776534-aa00-48f2-80ee-dadb2f6db765&response_mode=fragment&response_type=code&scope=openid&nonce=260e62f4-8f95-4a92-865d-ed64827dc286&kc_idp_hint=microsoft">CloudLabs Microsoft</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" href="{{ url('student/profile') }}">My Profile</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" href="{{ url('student/tutorials') }}">Tutorials</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]" href="{{ url('logout') }}">Logout</a>
                            </div>
                            {{-- Profile Pic (matches old .profile_pic: 80px, border-radius 100%, border 4px solid #fff, box-shadow) --}}
                            <div class="hidden lg:block w-[80px]">
                                <div class="w-[80px] h-[80px] overflow-hidden rounded-full border-[4px] border-white p-0 mt-[10px]" style="box-shadow: 0px 0px 9px 0px #a9a0a0; -webkit-box-shadow: 0px 0px 9px 0px #a9a0a0;">
                                    @if(Auth::User()->profile_image)
                                        <img loading="lazy" src="{{ asset('profile-images') }}/{{ Auth::User()->profile_image }}" class="w-full h-full overflow-hidden rounded-full p-0">
                                    @else
                                        <img loading="lazy" src="{{ asset('assets/dist/img/profile-pic-avatar.png') }}" class="w-full h-full overflow-hidden rounded-full p-0">
                                    @endif
                                </div>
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

    {{-- Main Content --}}
    <div class="min-h-screen" style="font-family: 'Nanum Gothic', sans-serif;">
        @yield('student-content')
    </div>

    {{-- Footer (matches old footer.blade.php exactly) --}}
    @if(!request()->is('student/assignment/*') && !request()->is('student/live/*') && !request()->is('*watch*') && !request()->is('*live-mode*') && !request()->is('*live-assignment*'))
    <footer>
        {{-- Upper Footer: bg #D2D2D2, py-5 (3rem) --}}
        <section class="bg-[#D2D2D2] py-[3rem]">
            <div class="container mx-auto px-[15px]">
                <div class="flex flex-wrap">
                    {{-- First footer group --}}
                    <div class="w-full md:w-4/12 sm:w-6/12 pl-[3rem] md:pl-0">
                        <div>
                            <a href="{{ url('student/home') }}">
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
                    Copyright@2022 <a href="{{ url('student/home') }}">VisualLearningKids.</a> <span>All rights reserved (Video process is patent pending)</span>
                </p>
            </div>
        </section>
    </footer>
    @endif
</div>
@endsection
