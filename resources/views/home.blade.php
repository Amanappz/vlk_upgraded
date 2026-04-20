{{--
    HOMEPAGE — EXACT MATCH TO visuallearningkids.com
    =================================================
    Extracted from live site CSS (main.css):

    CSS variables:  --button-background-green: #22C284  /  --primary-text-color: #262626
    Font:           Nanum Gothic, 400/700/800
    .page_push:     height: 90px
    .fixed-top.row: bg #fff, padding-bottom: 7px

    BANNER (.banners mt-4 mt-md-3 = mt-1.5rem, md:mt-1rem):
      NO background on section — the green shape IS part of Group-87@2x.png
      .banner_heading: 32px, 700, Nanum Gothic
      .decode_html_slide p: 18px, 500
      col-md-5 offset-md-1 → text col ~42% + 8% margin-left
      col-md-6 banner_left_image pr-lg-0 → image 50%, padding-right:0
      @1201px+: .banner_left_image img { margin-left: 12% }
      Slick: autoplay:false, dots:true, arrows:false, infinite:true
      Dot active:   width/height 25px, #71c19280, border-radius 100%, opacity 1
      Dot inactive: width/height 18px, #71c19280, border-radius 100%, opacity 0.75

    BG-LITE-PAPER-1: section-bg@2x.png, no-repeat, cover, center
    BG-LITE-PAPER-2: section-bg@2x-2.png, no-repeat, cover, center

    TESTIMONIALS (.testimonial_wrapper):
      padding: 7rem 0 10rem (>=1201px)  /  margin-bottom: 5rem
      ::before: laptop@2x.png, absolute, 1200px×800px, top:-54px, left:-32px (>=1201px)
      .testi_heading: #2D2D2D, 30px(mob:20px), uppercase, 700
      .testimonial_content: bg #F2F2F1, border-radius .35rem, box-shadow 0 0 12px 0 #00000078
        max-width: 40rem, margin: 0 auto
      .testi_image: 150×150px (mob:100px), border-radius 100%
      .testi_auth: 18px, uppercase, 600
      .testi_proffesion: 15px, 500
      Slick: autoplay:true, autoplaySpeed:2000

    GET IN TOUCH (.get_in_touch_section):
      bg: #F2F2F2, py-5 (3rem)
      .get_in_head: 28px, #262626, 700
      input: bg #F1F9FF, border 1px solid #22C284, Bootstrap form-control sizing
      button: bg #22C284, text #fff, px-4 (1.5rem horiz)

    FOOTER UPPER: bg #D2D2D2 / LOWER: bg #C8C8C8
--}}
@extends('layouts.app')
@section('title', 'Visual Learning Kids')
@section('content')
@php
    $logo_setting = \App\Models\LogoSetting::first();
    $footer_setting = \App\Models\FooterSetting::first();
@endphp

{{-- ========================================================
     OVERALL WRAPPER (matches .main_wrapper)
     ======================================================== --}}
<div style="width: 100%; overflow-x: hidden; font-family: 'Nanum Gothic', sans-serif; color: #262626;">

{{-- ========================================================
     NAVBAR
     ======================================================== --}}
<x-public-navbar />

{{-- ========================================================
     SECTION 1: BANNER SLIDER
     Live site: <section class="banners mt-4 mt-md-3">
       .banners_slider.container-fluid
       Each slide: .row.align-items-md-center.d-md-flex.pt-md-3
         left: .col-md-5.col-lg-5.pl-md-0.pl-lg-4.banner_contents.offset-md-1
         right: .col-md-6.banner_left_image.pr-lg-0
     Slick: autoplay:false, dots:true, arrows:false, infinite:true
     Alpine.js: NO auto-rotation, dots are clickable only
     ======================================================== --}}
@php
    $bannerSlides = isset($slides) ? $slides->where('section', 'slide')->values() : collect();
    $slideCount = $bannerSlides->count();
@endphp

<section style="margin-top: 1.5rem;"
         x-data="{ current: 0, total: {{ $slideCount }} }">

    {{-- Slides — absolutely stacked so only active is visible --}}
    <div style="position: relative; min-height: 300px; overflow: visible;">
        @if($bannerSlides->count() > 0)
            @foreach($bannerSlides as $idx => $slide)
            <div x-show="current === {{ $idx }}"
                 x-transition:enter="transition-opacity ease-in-out duration-500"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in-out duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 style="width: 100%;">

                {{-- Row: align-items-md-center d-md-flex pt-md-3 --}}
                <div style="display: flex; flex-wrap: wrap; align-items: center; padding-top: 1rem; max-width: 100vw;">

                    {{-- Text col: col-md-5 col-lg-5 pl-md-0 pl-lg-4 offset-md-1 --}}
                    <div style="
                        flex: 0 0 41.666%;
                        max-width: 41.666%;
                        padding-left: 1.5rem;
                        padding-right: 15px;
                        margin-left: 8.333%;
                        box-sizing: border-box;
                        "
                         class="max-[767px]:!flex-[0_0_100%] max-[767px]:!max-w-full max-[767px]:!ml-0 max-[767px]:!px-[15px]">
                        <h1 style="font-family: 'Nanum Gothic', sans-serif; font-size: 32px; font-weight: 700; color: #262626; line-height: 1.3; margin-bottom: 0;"
                            class="max-[575px]:!text-[22px]">
                            {{ $slide->heading }}
                        </h1>
                        <div style="margin-top: 1.5rem; margin-bottom: 1.5rem; font-family: 'Nanum Gothic', sans-serif; font-size: 18px; color: #262626; font-weight: 500;"
                             class="[&_p]:!font-['Nanum_Gothic',sans-serif] [&_p]:!text-[18px] [&_p]:!text-[#262626] [&_p]:!font-[500] [&_p]:!m-0 [&_span]:!font-['Nanum_Gothic',sans-serif] [&_span]:!text-[18px] [&_span]:!text-[#262626]">
                            {!! html_entity_decode($slide->content) !!}
                        </div>
                    </div>

                    {{-- Image col: col-md-6 banner_left_image pr-lg-0 --}}
                    <div style="
                        flex: 0 0 50%;
                        max-width: 50%;
                        padding-right: 0;
                        padding-left: 15px;
                        box-sizing: border-box;
                        "
                         class="max-[767px]:!flex-[0_0_100%] max-[767px]:!max-w-full max-[767px]:!mt-[30px] max-[767px]:!px-[15px]">
                        {{-- @1201px+: margin-left: 12% --}}
                        <img loading="lazy" src="{{ asset('assets/dist/img/Group-87@2x.png') }}"
                             style="max-width: 100%; height: auto; display: block; margin-left: 12%;"
                             class="max-[1200px]:!ml-0"
                             alt="Visual Learning Kids">
                    </div>
                </div>
            </div>
            @endforeach
        @else
        {{-- Fallback: no slides in DB --}}
        <div style="display: flex; flex-wrap: wrap; align-items: center; padding-top: 1rem;">
            <div style="flex:0 0 41.666%;max-width:41.666%;padding-left:1.5rem;padding-right:15px;margin-left:8.333%;"
                 class="max-[767px]:!flex-[0_0_100%] max-[767px]:!max-w-full max-[767px]:!ml-0 max-[767px]:!px-[15px]">
                <h1 style="font-family:'Nanum Gothic',sans-serif;font-size:32px;font-weight:700;color:#262626;">Make any Video become your Day's Lecture</h1>
                <p style="font-family:'Nanum Gothic',sans-serif;font-size:18px;color:#262626;font-weight:500;margin-top:1.5rem;">Our curriculum is designed to engage students with complex themes.</p>
            </div>
            <div style="flex:0 0 50%;max-width:50%;padding-right:0;"
                 class="max-[767px]:!flex-[0_0_100%] max-[767px]:!max-w-full max-[767px]:mt-[30px]">
                <img loading="lazy" src="{{ asset('assets/dist/img/Group-87@2x.png') }}" style="max-width:100%;height:auto;display:block;margin-left:12%;" class="max-[1200px]:!ml-0" alt="">
            </div>
        </div>
        @endif
    </div>

    {{-- -------------------------------------------------------
         SLIDER DOTS — below the slide, above YouTube
         Matches .slick-dots:
           Active dot:   25px × 25px, bg #71c19280, opacity 1
           Inactive dot: 18px × 18px, bg #71c19280, opacity 0.75
         ------------------------------------------------------- --}}
    @if($slideCount > 1)
    <div style="display: flex; justify-content: center; align-items: center; padding: 1rem 0 0.5rem; gap: 8px; list-style: none; margin: 0;">
        @for($d = 0; $d < $slideCount; $d++)
        <button
            x-on:click="current = {{ $d }}"
            style="border: none; cursor: pointer; border-radius: 100%; padding: 0; outline: none; transition: width 0.2s, height 0.2s, opacity 0.2s; background-color: #71c19280; display: block;"
            :style="current === {{ $d }}
                ? 'width:25px;height:25px;opacity:1;'
                : 'width:18px;height:18px;opacity:0.75;'"
            aria-label="Go to slide {{ $d + 1 }}">
        </button>
        @endfor
    </div>
    @endif

</section>

{{-- ========================================================
     SECTION 2: YOUTUBE VIDEO
     Live site: <section class="mt-4 mt-md-3">
       .container-fluid > .row.align-items-md-center.d-md-flex.pt-md-3.justify-content-center
       iframe 853×480, style="margin:22px auto"
     ======================================================== --}}
<section style="margin-top: 1.5rem;">
    <div style="max-width: 100%; overflow-x: hidden;">
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; padding-top: 0.75rem;">
            <iframe width="853" height="480"
                    src="https://www.youtube.com/embed/57eIYiNVyas"
                    style="margin: 22px auto; max-width: 100%; display: block;"
                    title="Visual Learning Kids Promotional Video"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 3: CONTENT UPPER (.bg-lite-paper-1)
     Live site: <section class="py-5 bg-lite-paper-1">
       .container > .row.align-items-md-center
         left:  .col-md-6 — Group-88@2x.png, img-fluid mt-md-5
         right: .col-md-6.pl-md-5 — heading + content
     ======================================================== --}}
<section style="
    padding-top: 3rem;
    padding-bottom: 3rem;
    background: url('{{ asset('assets/dist/img/section-bg@2x.png') }}') no-repeat center center;
    background-size: cover;
    ">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        @php $upperSlide = isset($slides) ? $slides->where('section','content')->where('section_type','upper')->first() : null; @endphp
        @if($upperSlide)
        <div style="display: flex; flex-wrap: wrap; align-items: center; margin: 0 -15px;">
            {{-- Image col: col-md-6 --}}
            <div style="flex: 0 0 50%; max-width: 50%; padding: 0 15px; box-sizing: border-box;"
                 class="max-[767px]:!flex-[0_0_100%] max-[767px]:!max-w-full">
                <img loading="lazy" src="{{ asset('assets/dist/img/Group-88@2x.png') }}"
                     style="max-width: 100%; height: auto; margin-top: 3rem; display: block;"
                     class="max-[767px]:!mt-0"
                     alt="Our Method">
            </div>
            {{-- Text col: col-md-6 pl-md-5 --}}
            <div style="flex: 0 0 50%; max-width: 50%; padding: 0 15px 0 3rem; box-sizing: border-box;"
                 class="max-[767px]:!flex-[0_0_100%] max-[767px]:!max-w-full max-[767px]:!pl-[15px] max-[767px]:mt-[1rem]">
                <h1 style="font-family: 'Nanum Gothic', sans-serif; font-size: 32px; font-weight: 700; color: #262626; margin-bottom: 0; line-height: 1.3;"
                    class="max-[575px]:!text-[22px]">
                    {{ $upperSlide->heading }}
                </h1>
                <div style="margin-top: 1.5rem; margin-bottom: 1.5rem; font-family: 'Nanum Gothic', sans-serif; font-size: 18px; color: #262626; font-weight: 500;"
                     class="[&_p]:!font-['Nanum_Gothic',sans-serif] [&_p]:!text-[18px] [&_p]:!text-[#262626] [&_p]:!font-[500] [&_span]:!font-['Nanum_Gothic',sans-serif] [&_span]:!text-[18px]">
                    {!! html_entity_decode($upperSlide->content) !!}
                </div>
            </div>
        </div>
        @else
        <div style="display: flex; flex-wrap: wrap; align-items: center; margin: 0 -15px;">
            <div style="flex:0 0 50%;max-width:50%;padding:0 15px;">
                <img loading="lazy" src="{{ asset('assets/dist/img/Group-88@2x.png') }}" style="max-width:100%;height:auto;margin-top:3rem;display:block;" alt="">
            </div>
            <div style="flex:0 0 50%;max-width:50%;padding:0 15px 0 3rem;">
                <h1 style="font-family:'Nanum Gothic',sans-serif;font-size:32px;font-weight:700;color:#262626;">Our method engages students in a way they can learn</h1>
                <p style="margin-top:1.5rem;font-family:'Nanum Gothic',sans-serif;font-size:18px;color:#262626;font-weight:500;">Videos come with markers underneath. Each marker represents a multiple-choice question.</p>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- ========================================================
     SECTION 4: CONTENT LOWER (.bg-lite-paper-2)
     Live site: <section class="py-5 bg-lite-paper-2">
       .container > .row.align-items-md-center
         left:  .col-md-6.pl-md-5 — heading + content
         right: .col-md-6 — Group 89@2x.png, img-fluid mt-md-5
     ======================================================== --}}
<section style="
    padding-top: 3rem;
    padding-bottom: 3rem;
    background: url('{{ asset('assets/dist/img/section-bg@2x-2.png') }}') no-repeat center center;
    background-size: cover;
    ">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        @php $lowerSlide = isset($slides) ? $slides->where('section','content')->where('section_type','lower')->first() : null; @endphp
        @if($lowerSlide)
        <div style="display: flex; flex-wrap: wrap; align-items: center; margin: 0 -15px;">
            {{-- Text col: col-md-6 pl-md-5 --}}
            <div style="flex: 0 0 50%; max-width: 50%; padding: 0 15px 0 3rem; box-sizing: border-box;"
                 class="max-[767px]:!flex-[0_0_100%] max-[767px]:!max-w-full max-[767px]:!pl-[15px] order-2 max-[767px]:!order-1">
                <h1 style="font-family: 'Nanum Gothic', sans-serif; font-size: 32px; font-weight: 700; color: #262626; margin-bottom: 0; line-height: 1.3;"
                    class="max-[575px]:!text-[22px]">
                    {{ $lowerSlide->heading }}
                </h1>
                <div style="margin-top: 1.5rem; margin-bottom: 1.5rem; font-family: 'Nanum Gothic', sans-serif; font-size: 18px; color: #262626; font-weight: 500;"
                     class="[&_p]:!font-['Nanum_Gothic',sans-serif] [&_p]:!text-[18px] [&_p]:!text-[#262626] [&_p]:!font-[500] [&_span]:!font-['Nanum_Gothic',sans-serif] [&_span]:!text-[18px]">
                    {!! html_entity_decode($lowerSlide->content) !!}
                </div>
            </div>
            {{-- Image col: col-md-6 --}}
            <div style="flex: 0 0 50%; max-width: 50%; padding: 0 15px; box-sizing: border-box;"
                 class="max-[767px]:!flex-[0_0_100%] max-[767px]:!max-w-full max-[767px]:!order-2">
                <img loading="lazy" src="{{ asset('assets/dist/img/Group 89@2x.png') }}"
                     style="max-width: 100%; height: auto; margin-top: 3rem; display: block;"
                     class="max-[767px]:!mt-0"
                     alt="All Students Learn">
            </div>
        </div>
        @else
        <div style="display: flex; flex-wrap: wrap; align-items: center; margin: 0 -15px;">
            <div style="flex:0 0 50%;max-width:50%;padding:0 15px 0 3rem;">
                <h1 style="font-family:'Nanum Gothic',sans-serif;font-size:32px;font-weight:700;color:#262626;">All Students Learn With VLK Content-Visual Driven Videos!</h1>
                <p style="margin-top:1.5rem;font-family:'Nanum Gothic',sans-serif;font-size:18px;color:#262626;font-weight:500;">Experience the power of engaging your class with our dynamic LIVE Mode feature.</p>
            </div>
            <div style="flex:0 0 50%;max-width:50%;padding:0 15px;">
                <img loading="lazy" src="{{ asset('assets/dist/img/Group 89@2x.png') }}" style="max-width:100%;height:auto;margin-top:3rem;display:block;" alt="">
            </div>
        </div>
        @endif
    </div>
</section>

{{-- ========================================================
     SECTION 5: TESTIMONIALS
     Live site: <section class="testimonial_wrapper">
       .container > .testimonial_section
         h2.testi_heading "our happy clients"
         .testimonial_content.testimonial_sliders.py-3.px-3.py-md-5.px-md-5.mt-2 style="line-height:1.4"
           Each slide: .testimonial_slide > .row.align-items-center
             .col-sm-4 > .testi_image > img
             .col-sm-8 > .testi_content > .decode_html + .row
               .col-sm-5: stars  /  .col-sm-7.text-sm-right: name + profession

     CSS:
       .testimonial_wrapper: padding 7rem 0 10rem (>=1201px), margin-bottom 5rem
       ::before: laptop@2x.png absolute 1200×800px top:-54px left:-32px (>=1201px)
       .testi_heading: #2D2D2D 30px uppercase 700
       .testimonial_content: bg #F2F2F1, border-radius .35rem, shadow 0 0 12px 0 #00000078
         max-width: 40rem, margin: 0 auto
       .testi_image: 150×150px, border-radius 100%
       .testi_auth: 18px uppercase 600
       .testi_proffesion: 15px 500
     Slick: autoplay:true autoplaySpeed:2000
     ======================================================== --}}
<section style="
    position: relative;
    padding-top: 7rem;
    padding-bottom: 10rem;
    margin-bottom: 5rem;
    overflow: visible;
    "
    class="max-[767px]:!pt-[3rem] max-[767px]:!pb-[3rem] max-[767px]:!mb-[2rem]"
    x-data="{
        current: 0,
        total: {{ isset($reviews) ? $reviews->count() : 0 }},
        timer: null,
        start() { if(this.total > 1) { this.timer = setInterval(() => { this.current = (this.current + 1) % this.total; }, 2000); } },
        stop() { clearInterval(this.timer); }
    }"
    x-init="start()"
    x-on:mouseenter="stop()"
    x-on:mouseleave="start()">

    {{-- Laptop background image (CSS ::before equivalent) --}}
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 0; pointer-events: none; overflow: hidden;"
         class="max-[767px]:hidden">
        <img loading="lazy" src="{{ asset('assets/dist/img/laptop@2x.png') }}"
             style="position: absolute; width: 1200px; height: 800px; object-fit: contain; top: -54px; left: -32px; background-repeat: no-repeat;"
             class="max-[991px]:!scale-[1] max-[991px]:!top-[36%] max-[991px]:!left-[-195px]"
             alt="">
    </div>

    <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px; position: relative; z-index: 1;">

        {{-- Heading --}}
        <h2 style="
            color: #2D2D2D;
            text-transform: uppercase;
            font-size: 30px;
            font-family: 'Nanum Gothic', sans-serif;
            font-weight: 700;
            text-align: center;
            margin-bottom: 0;
            "
            class="max-[575px]:!text-[20px]">
            our happy clients
        </h2>

        {{-- Testimonial card --}}
        <div style="
            background-color: #F2F2F1;
            border-radius: 0.35rem;
            box-shadow: 0px 0px 12px 0px rgba(0,0,0,0.47);
            padding: 1rem;
            margin-top: 0.5rem;
            max-width: 40rem;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.4;
            overflow: hidden;
            position: relative;
            "
             class="md:!px-[3rem] md:!py-[3rem]">

            @if(isset($reviews) && $reviews->count() > 0)
                @foreach($reviews as $ri => $review)
                <div x-show="current === {{ $ri }}"
                     x-transition:enter="transition-opacity ease-in-out duration-500"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity ease-in-out duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="testimonial-slide-item">

                    {{-- row.align-items-center --}}
                    <div style="display: flex; flex-wrap: wrap; align-items: center; max-width: 36rem;">

                        {{-- col-sm-4: avatar --}}
                        <div style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px;"
                             class="max-[575px]:!flex-[0_0_100%] max-[575px]:!max-w-full max-[575px]:mb-[1rem]">
                            {{-- .testi_image: 150×150px, border-radius 100% --}}
                            <div style="border-radius: 100%; overflow: hidden; width: 150px; height: 150px;"
                                 class="max-[575px]:!w-[100px] max-[575px]:!h-[100px] max-[575px]:mx-auto">
                                <img loading="lazy" src="{{ asset('review-images') }}/{{ $review->image }}"
                                     style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                     alt="{{ $review->reviewer }}">
                            </div>
                        </div>

                        {{-- col-sm-8: content --}}
                        <div style="flex: 0 0 66.666%; max-width: 66.666%; padding: 0 15px;"
                             class="max-[575px]:!flex-[0_0_100%] max-[575px]:!max-w-full">
                            {{-- Comment text (.decode_html) --}}
                            <div style="font-size: 16px; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; color: #262626;"
                                 class="[&_p]:!text-[16px] [&_p]:!font-['Nanum_Gothic',sans-serif] [&_p]:!font-[500] [&_p]:!text-[#262626] [&_p]:!mb-0 max-[575px]:[&_p]:!text-[14px]">
                                {!! html_entity_decode($review->comment) !!}
                            </div>

                            {{-- Stars row + author --}}
                            <div style="display: flex; flex-wrap: wrap; margin: 0; margin-top: 0.75rem;">
                                {{-- col-sm-5: stars, align-items-center, pl-sm-0 --}}
                                <div style="flex: 0 0 41.666%; max-width: 41.666%; display: flex; align-items: center; padding-left: 0;"
                                     class="max-[575px]:!flex-[0_0_100%] max-[575px]:!max-w-full">
                                    @for($s = $review->ratings; $s >= 1; $s--)
                                    <img loading="lazy" src="{{ asset('assets/dist/img/stars.svg') }}"
                                         style="margin-right: 0.5rem; width: 18px; height: 18px;"
                                         class="max-[575px]:w-[14px] max-[575px]:h-[14px]"
                                         alt="star">
                                    @endfor
                                </div>
                                {{-- col-sm-7: name + profession, text-sm-right --}}
                                <div style="flex: 0 0 58.333%; max-width: 58.333%; text-align: right;"
                                     class="max-[575px]:!flex-[0_0_100%] max-[575px]:!max-w-full max-[575px]:!text-left max-[575px]:mt-[0.5rem]">
                                    {{-- .testi_auth: 18px uppercase 600 --}}
                                    <p style="font-size: 18px; font-family: 'Nanum Gothic', sans-serif; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; color: #262626;">
                                        {{ $review->reviewer }}
                                    </p>
                                    {{-- .testi_proffesion: 15px 500 --}}
                                    <span style="font-size: 15px; font-family: 'Nanum Gothic', sans-serif; font-weight: 500; color: #262626; display: block;">
                                        {{ $review->profession }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach
            @endif
        </div>

    </div>
</section>

{{-- ========================================================
     SECTION 6: GET IN TOUCH
     Live site: <section class="get_in_touch_section py-5">
       .container > .row.align-items-center
         .col-sm-5: h3.get_in_head "Get in touch with us"
         .col-sm-7.col-md-7.offset-xl-2.col-xl-5.form-group.d-flex.align-items-center.mt-3.mt-sm-0
           input.form-control.get_in_touch_input + button.btn.btn_get_in_touch.px-4

     CSS:
       .get_in_touch_section: bg #F2F2F2
       .get_in_head: 28px, #262626, 700
       input: bg #F1F9FF, border 1px #22C284
       button: bg #22C284, border none
     ======================================================== --}}
<section style="background-color: #F2F2F2; padding-top: 3rem; padding-bottom: 3rem;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        <div style="display: flex; flex-wrap: wrap; align-items: center; margin: 0 -15px;">

            {{-- col-sm-5: heading --}}
            <div style="flex: 0 0 41.666%; max-width: 41.666%; padding: 0 15px; box-sizing: border-box;"
                 class="max-[575px]:!flex-[0_0_100%] max-[575px]:!max-w-full">
                <h3 style="color: #262626; font-weight: 700; font-size: 28px; font-family: 'Nanum Gothic', sans-serif; margin-bottom: 0;">
                    Get in touch with us
                </h3>
            </div>

            {{-- col-sm-7 col-md-7 offset-xl-2 col-xl-5: form --}}
            <div style="flex: 0 0 58.333%; max-width: 58.333%; padding: 0 15px; box-sizing: border-box; display: flex; align-items: center;"
                 class="max-[575px]:!flex-[0_0_100%] max-[575px]:!max-w-full max-[575px]:mt-[1rem]">
                <input type="text"
                       style="
                           flex: 1;
                           display: block;
                           width: 100%;
                           height: 38px;
                           padding: 6px 12px;
                           font-size: 1rem;
                           line-height: 1.5;
                           color: #495057;
                           background-color: #F1F9FF;
                           border: 1px solid #22C284;
                           border-radius: 4px;
                           outline: none;
                           font-family: 'Nanum Gothic', sans-serif;
                           transition: border-color 0.15s ease-in-out;
                       "
                       placeholder="Please Enter Your Email">
                <button type="button"
                        style="
                            background-color: #22C284;
                            color: #ffffff;
                            border: none;
                            outline: none;
                            padding: 6px 24px;
                            margin-left: 8px;
                            height: 38px;
                            border-radius: 4px;
                            font-family: 'Nanum Gothic', sans-serif;
                            font-size: 1rem;
                            cursor: pointer;
                            white-space: nowrap;
                            transition: background-color 0.2s;
                        "
                        onmouseover="this.style.backgroundColor='#1da96f'"
                        onmouseout="this.style.backgroundColor='#22C284'">
                    Submit
                </button>
            </div>

        </div>
    </div>
</section>

{{-- ========================================================
     FOOTER
     ======================================================== --}}
<x-public-footer />

</div>{{-- end .main_wrapper --}}

{{-- ========================================================
     SCRIPTS: Bullhorn audio
     ======================================================== --}}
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
                var base = document.querySelector('meta[name="base-url"]').getAttribute('content');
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
