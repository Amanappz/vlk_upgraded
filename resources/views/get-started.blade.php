{{--
    GET STARTED PAGE (/get-started)
    Exact match to visuallearningkids.com/get-started
    ---------------------------------------------------
    CSS values extracted from live site:

    NAVBAR:
      .not_user: color #262626, font-family 'Nanum Gothic', font-weight 400, line-height 45px
      a.sign_up: color #22C284 !important, font-size 18px !important, text-transform capitalize !important
      .login_text (Login link): same .sign_up class = same green styling

    WELCOME SECTION:
      .bg-lite-paper-1: background url('section-bg@2x.png') no-repeat center center / cover
      .welcome_section: min-height 80vh
      .welcome_heading: color #262626, font-family 'Nanum Gothic', font-weight 700, font-size 44px, margin-bottom 30px
        (36px at <=768px breakpoint)
      .f_18: font-size 18px
      .green_btn: background-color #22C284
      .bold_font: font-family 'Nanum Gothic', font-weight 700, font-size 20px

    BUTTON COLUMNS (Bootstrap grid equivalents):
      col-9 = 75% at xs (<576px)
      col-sm-6 = 50% at sm (≥576px)
      col-md-4 = 33.333% at md (≥768px)
      Student column: mt-3 (1rem margin-top) at xs, mt-sm-0 at sm+

    LOADING OVERLAY:
      #overlay: fixed, full screen, white, z-index high
      .cv-spinner: centered
      .spinner: 40px circle, border 4px, animated spin
      .se-pre-con: fixed, full-screen overlay that fades out on window load
--}}
@extends('layouts.app')

@section('title', 'Visual Learning Kids')

@section('content')
@php
    $logo_setting = \App\Models\LogoSetting::first();
    $footer_setting = \App\Models\FooterSetting::first();
@endphp

{{-- Page loading overlay (matches live site) --}}
<div id="gs-overlay" style="position: fixed; top: 0; bottom: 0; left: 0; right: 0; background: #fff; z-index: 9999; display: flex; align-items: center; justify-content: center;">
    <div style="height: 100%; display: flex; justify-content: center; align-items: center;">
        <span style="display: inline-block; width: 40px; height: 40px; border: 4px solid #ddd; border-top: 4px solid #2e93e6; border-radius: 50%; animation: gs-spin 0.8s linear infinite;"></span>
    </div>
</div>
<style>
@keyframes gs-spin { to { transform: rotate(360deg); } }
</style>

<div style="width: 100%; overflow-x: hidden;"
     x-data="{ mode: 'login' }">

    {{-- =====================================================
         NAVBAR (custom variant for get-started page)
         Live CSS:
           .not_user: color #262626, font-weight 400, line-height 45px
           a.sign_up: color #22C284, font-size 18px, text-transform capitalize
         ===================================================== --}}
    <div class="fixed top-0 left-0 right-0 z-50 bg-white" style="padding-bottom: 7px;">
        <div class="container mx-auto px-[15px]" style="max-width: 1200px;">
            <nav style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; padding: 1rem 0; background: #fff;">
                {{-- Logo --}}
                <a href="{{ url('/') }}" style="flex-shrink: 0; display: inline-block;">
                    @if(isset($logo_setting) && $logo_setting->image)
                        <img loading="lazy" src="{{ asset('assets/dist/img') }}/{{ $logo_setting->image }}"
                             style="width: 120px;" class="max-[1200px]:!w-[100px]" alt="VLK">
                    @else
                        <img loading="lazy" src="{{ asset('assets/dist/img/logo.svg') }}"
                             style="width: 120px;" class="max-[1200px]:!w-[100px]" alt="VLK">
                    @endif
                </a>

                {{-- Mobile toggler --}}
                <button class="lg:hidden"
                        style="background: transparent; border: 1px solid rgba(0,0,0,0.1); border-radius: 4px; padding: 0.25rem 0.75rem; cursor: pointer;"
                        onclick="document.getElementById('gsNavbarNav').classList.toggle('hidden')">
                    <span style="display: inline-block; width: 1.5em; height: 1.5em; background-image: url(&quot;data:image/svg+xml,%3csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3e%3cpath stroke='rgba(0,0,0,0.5)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e&quot;); background-repeat: no-repeat; background-size: 100%;"></span>
                </button>

                {{-- Nav links: "I am not a user, Sign Up | Login"
                     .not_user: color #262626, font-weight 400, line-height 45px
                     a.sign_up: color #22C284, font-size 18px, text-transform capitalize --}}
                <div id="gsNavbarNav" class="hidden lg:flex lg:items-center">
                    <div style="display: flex; align-items: center; gap: 0.25rem;">
                        <span style="font-family: 'Nanum Gothic', sans-serif; color: #262626; font-weight: 400; line-height: 45px; padding: 0 0.5rem;"
                              x-text="mode === 'login' ? 'I am not a user,' : 'Already have an account?'"></span>
                        {{-- Sign Up link — green, 18px, capitalize --}}
                        <a href="#"
                           x-show="mode === 'login'"
                           x-on:click.prevent="mode = 'signup'"
                           style="font-family: 'Nanum Gothic', sans-serif; font-size: 18px; color: #22C284; font-weight: 600; text-transform: capitalize; text-decoration: none; padding: 0.5rem; transition: color 0.2s; margin-right: 1.25rem;">Sign Up</a>
                        {{-- Login link — green, 18px, capitalize --}}
                        <a href="#"
                           x-show="mode === 'signup'"
                           x-cloak
                           x-on:click.prevent="mode = 'login'"
                           style="font-family: 'Nanum Gothic', sans-serif; font-size: 18px; color: #22C284; font-weight: 600; text-transform: capitalize; text-decoration: none; padding: 0.5rem; transition: color 0.2s; margin-right: 1.25rem;">Login</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <div style="height: 90px;"></div>

    {{-- =====================================================
         LOGIN SECTION (default visible)
         .welcome_section: min-height 80vh
         .welcome_heading: 44px desktop, margin-bottom 30px
         .bold_font: font-size 20px
         col-9 col-sm-6 col-md-4 equivalents
         ===================================================== --}}
    <div x-show="mode === 'login'"
         x-transition:enter="transition-opacity duration-300 ease-in-out"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">
        <section style="padding-bottom: 3rem; padding-top: 0.75rem; background: url('{{ asset('assets/dist/img/section-bg@2x.png') }}') no-repeat center center / cover; min-height: 80vh;"
                 class="sm:py-[3rem] md:mt-[0.75rem] lg:mt-[1.5rem]">
            <div class="container mx-auto px-[15px]" style="max-width: 1200px;">
                {{-- welcome_heading: 44px desktop, 36px <=768px, margin-bottom 30px --}}
                <h1 style="text-align: center; font-family: 'Nanum Gothic', sans-serif; font-weight: 700; font-size: 44px; color: #262626; margin-top: 0.75rem; margin-bottom: 30px;"
                    class="md:mt-[1.5rem] max-[768px]:!text-[36px]">
                    Welcome Back !
                </h1>
                {{-- f_18: font-size 18px, mb-3 mb-md-5 = mb 1rem, mb-md 3rem --}}
                <p style="text-align: center; font-family: 'Nanum Gothic', sans-serif; font-size: 18px; color: #262626; margin-bottom: 1rem;"
                   class="md:!mb-[3rem]">
                    Ready to start the class ?
                </p>
                {{-- Row: align-items-center justify-content-center
                     Teacher: col-9 col-sm-6 col-md-4
                     Student: col-9 col-sm-6 col-md-4 mt-3 mt-sm-0 --}}
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center;">
                    <div style="padding: 0 15px; flex: 0 0 33.333%; max-width: 33.333%;"
                         class="max-[767px]:!flex-[0_0_50%] max-[767px]:!max-w-[50%] max-[575px]:!flex-[0_0_75%] max-[575px]:!max-w-[75%]">
                        <a href="{{ url('login/1') }}" style="display: block;">
                            <button type="button"
                                    style="width: 100%; text-align: center; background-color: #22C284; color: #ffffff; border: none; padding: 0.375rem 0.75rem; border-radius: 4px; font-family: 'Nanum Gothic', sans-serif; font-weight: 700; font-size: 20px; cursor: pointer; transition: background 0.2s;"
                                    onmouseover="this.style.backgroundColor='#1da96f'" onmouseout="this.style.backgroundColor='#22C284'">
                                I am a Teacher
                            </button>
                        </a>
                    </div>
                    <div style="padding: 0 15px; flex: 0 0 33.333%; max-width: 33.333%;"
                         class="max-[767px]:!flex-[0_0_50%] max-[767px]:!max-w-[50%] max-[575px]:!flex-[0_0_75%] max-[575px]:!max-w-[75%] max-[575px]:!mt-[1rem]">
                        <a href="{{ url('login/2') }}" style="display: block;">
                            <button type="button"
                                    style="width: 100%; text-align: center; background-color: #22C284; color: #ffffff; border: none; padding: 0.375rem 0.75rem; border-radius: 4px; font-family: 'Nanum Gothic', sans-serif; font-weight: 700; font-size: 20px; cursor: pointer; transition: background 0.2s;"
                                    onmouseover="this.style.backgroundColor='#1da96f'" onmouseout="this.style.backgroundColor='#22C284'">
                                I am a Student
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- =====================================================
         SIGNUP SECTION (shown when "Sign Up" clicked)
         Same styles as login section
         ===================================================== --}}
    <div x-show="mode === 'signup'"
         x-cloak
         x-transition:enter="transition-opacity duration-300 ease-in-out"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">
        <section style="padding-bottom: 3rem; padding-top: 0.75rem; background: url('{{ asset('assets/dist/img/section-bg@2x.png') }}') no-repeat center center / cover; min-height: 80vh;"
                 class="sm:py-[3rem] md:mt-[0.75rem] lg:mt-[1.5rem]">
            <div class="container mx-auto px-[15px]" style="max-width: 1200px;">
                <h1 style="text-align: center; font-family: 'Nanum Gothic', sans-serif; font-weight: 700; font-size: 44px; color: #262626; margin-top: 0.75rem; margin-bottom: 30px;"
                    class="md:mt-[1.5rem] max-[768px]:!text-[36px]">
                    Start with Visual Learing Kids
                </h1>
                <p style="text-align: center; font-family: 'Nanum Gothic', sans-serif; font-size: 18px; color: #262626; margin-bottom: 1rem;"
                   class="md:!mb-[3rem]">
                    Stop boring classes in their tracks.
                </p>
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center;">
                    <div style="padding: 0 15px; flex: 0 0 33.333%; max-width: 33.333%;"
                         class="max-[767px]:!flex-[0_0_50%] max-[767px]:!max-w-[50%] max-[575px]:!flex-[0_0_75%] max-[575px]:!max-w-[75%]">
                        <a href="{{ url('signup/1') }}" style="display: block;">
                            <button type="button"
                                    style="width: 100%; text-align: center; background-color: #22C284; color: #ffffff; border: none; padding: 0.375rem 0.75rem; border-radius: 4px; font-family: 'Nanum Gothic', sans-serif; font-weight: 700; font-size: 20px; cursor: pointer; transition: background 0.2s;"
                                    onmouseover="this.style.backgroundColor='#1da96f'" onmouseout="this.style.backgroundColor='#22C284'">
                                I am a Teacher
                            </button>
                        </a>
                    </div>
                    <div style="padding: 0 15px; flex: 0 0 33.333%; max-width: 33.333%;"
                         class="max-[767px]:!flex-[0_0_50%] max-[767px]:!max-w-[50%] max-[575px]:!flex-[0_0_75%] max-[575px]:!max-w-[75%] max-[575px]:!mt-[1rem]">
                        <a href="{{ url('signup/2') }}" style="display: block;">
                            <button type="button"
                                    style="width: 100%; text-align: center; background-color: #22C284; color: #ffffff; border: none; padding: 0.375rem 0.75rem; border-radius: 4px; font-family: 'Nanum Gothic', sans-serif; font-weight: 700; font-size: 20px; cursor: pointer; transition: background 0.2s;"
                                    onmouseover="this.style.backgroundColor='#1da96f'" onmouseout="this.style.backgroundColor='#22C284'">
                                I am a Student
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Footer --}}
    <x-public-footer />

</div>

@push('scripts')
<script>
    // Fade out loading overlay on page load (matches live site .se-pre-con fadeOut)
    window.addEventListener('load', function() {
        var overlay = document.getElementById('gs-overlay');
        if (overlay) {
            overlay.style.transition = 'opacity 0.5s ease';
            overlay.style.opacity = '0';
            setTimeout(function() { overlay.style.display = 'none'; }, 500);
        }
    });
</script>
@endpush

@endsection
