{{-- Public Footer — matches vlk_new layouts/footer.blade.php exactly --}}
<footer>
    {{-- Upper Footer: bg #D2D2D2, py-5 (3rem) --}}
    <section class="bg-[#D2D2D2] py-[3rem]">
        <div class="container mx-auto px-[15px]">
            <div class="flex flex-wrap">
                {{-- First footer group (Logo + description) --}}
                <div class="w-full md:w-4/12 sm:w-6/12 pl-[3rem] md:pl-0">
                    <div>
                        <a href="{{ url('/') }}">
                            @if(isset($logo_setting) && $logo_setting->image)
                                <img loading="lazy" src="{{ asset('assets/dist/img') }}/{{ $logo_setting->image }}">
                            @else
                                <img loading="lazy" src="{{ asset('assets/dist/img/logo.svg') }}">
                            @endif
                        </a>
                        @if(isset($footer_setting))
                            <div class="mt-[1rem] text-[16px] text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] [&_p]:mt-[1rem] [&_p]:mb-0">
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
                            <a href="https://www.facebook.com/VisualLearningKids" target="_blank" class="w-[34px] h-[34px] transition duration-200 hover:opacity-70">
                                <img loading="lazy" src="{{ asset('assets/dist/img/facebook.svg') }}" class="w-full h-full">
                            </a>
                            <a href="https://www.instagram.com/kidsvisuallearning/" target="_blank" class="w-[34px] h-[34px] ml-[0.5rem] transition duration-200 hover:opacity-70">
                                <img loading="lazy" src="{{ asset('assets/dist/img/instagram.svg') }}" class="w-full h-full">
                            </a>
                            <a href="https://www.linkedin.com/in/arles-carballo-a18775210/" target="_blank" class="w-[34px] h-[34px] ml-[0.5rem] transition duration-200 hover:opacity-70">
                                <img loading="lazy" src="{{ asset('assets/dist/img/linkedin.svg') }}" class="w-full h-full">
                            </a>
                            <a href="https://twitter.com/KidsVisual" target="_blank" class="w-[34px] h-[34px] ml-[0.5rem] transition duration-200 hover:opacity-70">
                                <img loading="lazy" src="{{ asset('assets/dist/img/twitter.svg') }}" class="w-full h-full">
                            </a>
                        </div>
                        <p class="mb-0 mt-[1rem] text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600]">
                            <a href="mailto:visuallearningkids@gmail.com" class="text-[#262626] hover:text-[#22C284] transition duration-200">visuallearningkids@gmail.com</a>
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
                Copyright@{{ date('Y') }} <a href="{{ url('/') }}" class="text-[#262626] hover:text-[#22C284]">VisualLearningKids.</a>
                <span>All rights reserved (Video process is patent pending)</span>
            </p>
        </div>
    </section>
</footer>
