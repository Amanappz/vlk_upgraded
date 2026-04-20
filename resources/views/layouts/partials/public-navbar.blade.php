{{-- Public Navbar — matches vlk_new layouts/master.blade.php + layouts/navbar.blade.php (guest variant) --}}
<div class="fixed top-0 left-0 right-0 z-50 bg-white" style="padding-bottom: 7px;">
    <div class="container mx-auto px-[15px]">
        <div class="flex flex-wrap">
            <div class="w-full pr-0">
                <nav class="flex flex-wrap items-center justify-between py-[1rem] bg-white">
                    {{-- Brand Logo --}}
                    <a class="flex-shrink-0" href="{{ url('/') }}">
                        @if(isset($logo_setting) && $logo_setting->image)
                            <img loading="lazy" src="{{ asset('assets/dist/img') }}/{{ $logo_setting->image }}" class="w-[120px] max-[575px]:w-[100px] max-[1200px]:w-[100px] min-[1201px]:w-[120px]">
                        @else
                            <img loading="lazy" src="{{ asset('assets/dist/img/logo.svg') }}" class="w-[120px] max-[575px]:w-[100px] max-[1200px]:w-[100px] min-[1201px]:w-[120px]">
                        @endif
                    </a>

                    {{-- Mobile Toggle --}}
                    <button class="lg:hidden inline-flex items-center justify-center p-2 border border-[#ddd] rounded text-[#262626]"
                            type="button"
                            x-data
                            x-on:click="$refs.navMenu.classList.toggle('hidden')">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    {{-- Nav Links: yielded by child views, or default guest links --}}
                    @hasSection('navbar-links')
                        @yield('navbar-links')
                    @else
                        <div x-ref="navMenu" class="hidden lg:flex lg:items-center lg:ml-auto">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:ml-auto">
                                <span class="playWAV cursor-pointer">
                                    <i class="fa fa-bullhorn" style="margin-top: 10px; margin-right: 10px; font-size: 21px; cursor: pointer;"></i>
                                </span>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]"
                                   href="{{ url('blogs') }}">Our Clients</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]"
                                   href="#">open class</a>
                                <a class="block py-[8px] px-[8px] lg:mr-[1.5rem] text-[#262626] font-[600] text-[14px] uppercase font-['Nanum_Gothic',sans-serif] transition duration-200 hover:text-[#22C284]"
                                   href="{{ url('reviews') }}">Reviews</a>
                                <a class="block py-[8px] px-[8px] bg-[#22C284] text-white text-center w-[114px] font-['Nanum_Gothic',sans-serif] font-[600] text-[14px] uppercase rounded transition duration-200 hover:opacity-90"
                                   href="{{ url('get-started') }}">log in</a>
                            </div>
                        </div>
                    @endif
                </nav>
            </div>
        </div>
    </div>
</div>
{{-- Page push spacer (matches old .page_push height: 90px) --}}
<div class="h-[90px]"></div>
