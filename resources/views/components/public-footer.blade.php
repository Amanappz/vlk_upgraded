{{--
    PUBLIC FOOTER COMPONENT
    Exact match to visuallearningkids.com footer
    -----------------------------------------------
    Upper footer: bg #D2D2D2, py-5 (3rem)
    Lower footer: bg #C8C8C8, py-3 (1rem)
    Col 1 (logo + address): pl-5 pl-md-0
    Col 2 (Resources): pl-md-4 pl-lg-5 mt-4 mt-md-0
      h3: 20px, #262626, font-weight:600, pl:38px
      underline: 1px, w:92px, ml:38px, mb:15px, bg:#262626
      li links: 14px, #262626, no-underline, hover:#22C284
    Col 3 (Follow Us): pl-md-4 pl-lg-5 pl-5 mt-4 mt-md-0
      h3: 20px, #262626, font-weight:600
      underline: 1px, w:124px, bg:#262626
      social icons: 34x34px
    Copyright: #262626, 14px, font-weight:600
--}}
@php
    $logo_setting = \App\Models\LogoSetting::first();
    $footer_setting = \App\Models\FooterSetting::first();
@endphp

<footer>
    {{-- Upper footer --}}
    <section style="background-color: #D2D2D2; padding-top: 3rem; padding-bottom: 3rem;">
        <div class="container mx-auto px-[15px]" style="max-width: 1200px;">
            <div class="flex flex-wrap -mx-[15px]">

                {{-- Column 1: Logo + description --}}
                <div class="w-full md:w-4/12 sm:w-6/12 px-[15px] pl-[3rem] md:pl-[15px]">
                    <div>
                        <a href="{{ url('/') }}">
                            @if(isset($logo_setting) && $logo_setting->image)
                                <img loading="lazy" src="{{ asset('assets/dist/img') }}/{{ $logo_setting->image }}" alt="Visual Learning Kids">
                            @else
                                <img loading="lazy" src="{{ asset('assets/dist/img/logo.svg') }}" alt="Visual Learning Kids">
                            @endif
                        </a>
                        @if(isset($footer_setting) && $footer_setting->value)
                            <div style="margin-top: 1rem; margin-bottom: 0;">
                                <p style="font-size: 16px; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 600; margin-top: 1rem; margin-bottom: 0;">
                                    {!! html_entity_decode($footer_setting->value) !!}
                                </p>
                            </div>
                        @else
                            <p style="font-size: 16px; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 600; margin-top: 1rem; margin-bottom: 0;">
                                &nbsp;VLK Corporate Offices<br>
                                &nbsp;Miami, Florida 33176<br>
                                &nbsp;305-992-5783
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Column 2: Resources --}}
                <div class="w-full md:w-4/12 sm:w-6/12 px-[15px] md:pl-[1.5rem] lg:pl-[3rem] mt-[1.5rem] md:mt-0">
                    <div>
                        <h3 style="font-size: 20px; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 600; margin-bottom: 2px; padding-left: 38px;">Resources</h3>
                        <span style="display: block; height: 1px; width: 92px; background-color: #262626; margin-left: 38px; margin-bottom: 15px;"></span>
                        <ul style="list-style-type: none; padding: 0; margin: 0;">
                            <li style="margin-bottom: 5px;"><a href="{{ url('about-us') }}" style="text-decoration: none; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; transition: color 0.2s ease-in;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">About Us</a></li>
                            <li style="margin-bottom: 5px;"><a href="{{ url('blogs') }}" style="text-decoration: none; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; transition: color 0.2s ease-in;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">Blogs</a></li>
                            <li style="margin-bottom: 5px;"><a href="{{ url('contact-us') }}" style="text-decoration: none; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; transition: color 0.2s ease-in;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">Contact Us</a></li>
                            <li style="margin-bottom: 5px;"><a href="#" style="text-decoration: none; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; transition: color 0.2s ease-in;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">FAQ'S</a></li>
                            <li style="margin-bottom: 5px;"><a href="https://www.youtube.com/t/terms" target="_blank" style="text-decoration: none; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; transition: color 0.2s ease-in;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">Youtube Terms of Services</a></li>
                            <li style="margin-bottom: 5px;"><a href="https://policies.google.com/privacy" target="_blank" style="text-decoration: none; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; transition: color 0.2s ease-in;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">Google Privacy Policy</a></li>
                            <li style="margin-bottom: 5px;"><a href="{{ url('privacy-policy') }}" target="_blank" style="text-decoration: none; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; transition: color 0.2s ease-in;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'"> VLK Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>

                {{-- Column 3: Follow Us On --}}
                <div class="w-full md:w-4/12 px-[15px] pl-[3rem] md:pl-[1.5rem] lg:pl-[3rem] mt-[1.5rem] md:mt-0">
                    <div>
                        <h3 style="font-size: 20px; color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 600; margin-bottom: 2px;">Follow Us On</h3>
                        <span style="display: block; height: 1px; width: 124px; background-color: #262626; margin-bottom: 15px;"></span>
                        <div style="display: flex; align-items: center; margin-top: 1.5rem;">
                            <a href="https://www.facebook.com/VisualLearningKids" target="_blank" style="width: 34px; height: 34px; display: inline-block; transition: opacity 0.2s ease-in;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                <img loading="lazy" src="{{ asset('assets/dist/img/facebook.svg') }}" style="width: 100%; height: 100%;" alt="Facebook">
                            </a>
                            <a href="https://www.instagram.com/kidsvisuallearning/" target="_blank" style="width: 34px; height: 34px; display: inline-block; margin-left: 8px; transition: opacity 0.2s ease-in;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                <img loading="lazy" src="{{ asset('assets/dist/img/instagram.svg') }}" style="width: 100%; height: 100%;" alt="Instagram">
                            </a>
                            <a href="https://www.linkedin.com/in/arles-carballo-a18775210/" target="_blank" style="width: 34px; height: 34px; display: inline-block; margin-left: 8px; transition: opacity 0.2s ease-in;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                <img loading="lazy" src="{{ asset('assets/dist/img/linkedin.svg') }}" style="width: 100%; height: 100%;" alt="LinkedIn">
                            </a>
                            <a href="https://twitter.com/KidsVisual" target="_blank" style="width: 34px; height: 34px; display: inline-block; margin-left: 8px; transition: opacity 0.2s ease-in;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                <img loading="lazy" src="{{ asset('assets/dist/img/twitter.svg') }}" style="width: 100%; height: 100%;" alt="Twitter">
                            </a>
                        </div>
                        <p style="color: #262626; font-family: 'Nanum Gothic', sans-serif; font-weight: 600; margin-bottom: 0; margin-top: 1rem;">
                            <a href="mailto:visuallearningkids@gmail.com" style="color: #262626; text-decoration: none;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">visuallearningkids@gmail.com</a>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Lower footer --}}
    <section style="background-color: #C8C8C8; padding-top: 1rem; padding-bottom: 1rem;">
        <div class="container mx-auto px-[15px]" style="max-width: 1200px;">
            <p style="margin-bottom: 0; color: #262626; font-size: 14px; font-weight: 600; text-align: center;">
                Copyright@2022 <a href="{{ url('/') }}" style="color: #262626; text-decoration: none;" onmouseover="this.style.color='#22C284'" onmouseout="this.style.color='#262626'">VisualLearningKids.</a>
                <span>All rights reserved (Video process is patent pending) </span>
            </p>
        </div>
    </section>
</footer>
