{{--
    PUBLIC NAVBAR COMPONENT
    Exact match to visuallearningkids.com navbar
    -----------------------------------------------
    Colors:
      bg: #ffffff
      nav-link text: #262626 (--primary-text-color)
      nav-link hover: #22C284 (--button-background-green)
      log-in btn bg: #22C284, text: #ffffff
      log-in btn width: 114px
    Font: 'Nanum Gothic', sans-serif; 14px; font-weight: 600; uppercase
    Logo: 120px desktop (>=1201px), 100px otherwise
    navbar py: 1rem (py-3 Bootstrap = 1rem)
    .page_push height: 90px
    fixed-top: container > row.fixed-top > col > nav
--}}
@php
    $logo_setting = \App\Models\LogoSetting::first();
@endphp

{{-- Fixed navbar: exact Bootstrap 4 structure from live site --}}
<div class="fixed top-0 left-0 right-0 z-50 bg-white" style="padding-bottom: 7px;">
    <div class="container mx-auto px-[15px]" style="max-width: 1200px;">
        <nav class="flex items-center justify-between py-[1rem] bg-white" style="position: relative;">
            {{-- Brand / Logo --}}
            <a href="{{ url('/') }}" class="flex-shrink-0">
                @if(isset($logo_setting) && $logo_setting->image)
                    <img loading="lazy" src="{{ asset('assets/dist/img') }}/{{ $logo_setting->image }}"
                         style="width: 120px;"
                         class="max-[1200px]:!w-[100px]"
                         alt="Visual Learning Kids">
                @else
                    <img loading="lazy" src="{{ asset('assets/dist/img/logo.svg') }}"
                         style="width: 120px;"
                         class="max-[1200px]:!w-[100px]"
                         alt="Visual Learning Kids">
                @endif
            </a>

            {{-- Mobile hamburger (matches Bootstrap 4 navbar-toggler) --}}
            <button id="navToggler"
                    class="lg:hidden inline-flex items-center justify-center p-[4px] border border-[rgba(0,0,0,0.1)] rounded"
                    type="button"
                    style="padding: 0.25rem 0.75rem; background: transparent; border: 1px solid rgba(0,0,0,0.1); border-radius: 4px; cursor: pointer;"
                    onclick="document.getElementById('navbarNav').classList.toggle('hidden')">
                <span style="display: inline-block; width: 1.5em; height: 1.5em; vertical-align: middle; background-image: url(&quot;data:image/svg+xml,%3csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3e%3cpath stroke='rgba(0,0,0,0.5)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e&quot;); background-repeat: no-repeat; background-position: center center; background-size: 100%;"></span>
            </button>

            {{-- Nav links (guest) --}}
            <div id="navbarNav" class="hidden lg:flex lg:items-center w-full lg:w-auto">
                <div class="flex flex-col lg:flex-row lg:items-center lg:ml-auto py-[0.5rem] lg:py-0">
                    {{-- Bullhorn audio --}}
                    <span class="playWAV cursor-pointer">
                        <i class="fa fa-bullhorn" style="margin-top: 10px; margin-right: 10px; font-size: 21px; cursor: pointer;"></i>
                    </span>
                    {{-- Our Clients --}}
                    <a class="block py-[0.5rem] px-[0.5rem] lg:mr-[1.5rem]"
                       href="{{ url('blogs') }}"
                       style="color: #262626; font-weight: 600; font-size: 14px; text-transform: uppercase; font-family: 'Nanum Gothic', sans-serif; text-decoration: none; transition: color 0.2s ease-in;"
                       onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">Our Clients</a>
                    {{-- Open class --}}
                    <a class="block py-[0.5rem] px-[0.5rem] lg:mr-[1.5rem]"
                       href="#"
                       style="color: #262626; font-weight: 600; font-size: 14px; text-transform: uppercase; font-family: 'Nanum Gothic', sans-serif; text-decoration: none; transition: color 0.2s ease-in;"
                       onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">open class</a>
                    {{-- Reviews --}}
                    <a class="block py-[0.5rem] px-[0.5rem] lg:mr-[1.5rem]"
                       href="{{ url('reviews') }}"
                       style="color: #262626; font-weight: 600; font-size: 14px; text-transform: uppercase; font-family: 'Nanum Gothic', sans-serif; text-decoration: none; transition: color 0.2s ease-in;"
                       onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">Reviews</a>
                    {{-- Log In button --}}
                    <a class="block py-[0.5rem] px-[0.5rem] text-center"
                       href="{{ url('get-started') }}"
                       style="background-color: #22C284; color: #ffffff !important; width: 114px; font-family: 'Nanum Gothic', sans-serif; font-weight: 600; font-size: 14px; text-transform: uppercase; text-decoration: none; border-radius: 4px;">log in</a>
                </div>
            </div>
        </nav>
    </div>
</div>

{{-- Page push spacer: height 90px (matches .page_push) --}}
<div style="height: 90px;"></div>
