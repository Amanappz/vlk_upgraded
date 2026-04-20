@extends('layouts.app')
@section('title', 'About Us - Visual Learning Kids')
@section('content')
<div style="width:100%;overflow-x:hidden;font-family:'Nanum Gothic',sans-serif;color:#262626;">
<x-public-navbar />
<div style="height:90px;"></div>

<section class="py-[3rem] mt-[1rem]">
    <div style="background:#22C284;color:#fff;padding:2rem 0;">
        <div class="container mx-auto px-[15px] flex items-center justify-start" style="max-width:1200px;">
            <h2 style="font-weight:700;font-size:32px;color:#fff;margin:0;">About Us</h2>
        </div>
    </div>

    <div class="container mx-auto px-[15px] mt-[1.5rem]" style="max-width:1200px;">
        <div class="p-[1rem] mt-[1rem]">
            <div class="prose max-w-none" style="font-size:16px;line-height:1.6;">
                {!! html_entity_decode($heading ?? '') !!}
            </div>
        </div>

        @if($cards->count())
        <div class="p-[1rem] md:p-[3rem]">
            <div class="grid md:grid-cols-2 gap-[2rem]">
                @foreach($cards as $card)
                    <div class="rounded p-[1rem]" style="background:#e9f9f1;border:1px solid #22C284;">
                        <h5 style="font-weight:700;font-size:20px;margin-bottom:0.75rem;">{{ $card->heading }}</h5>
                        @if($card->sub_heading)
                            <div style="font-weight:700;margin-bottom:0.5rem;">{{ $card->sub_heading }}</div>
                        @endif
                        <div class="prose max-w-none" style="font-size:15px;">{!! html_entity_decode($card->content) !!}</div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($team->count())
        <div class="mt-[2rem]">
            <h3 style="color:#22C284;font-weight:700;font-size:24px;margin-bottom:1rem;">Our Team</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-[1.5rem]">
                @foreach($team as $member)
                    <div class="text-center">
                        @if($member->image)
                            <img loading="lazy" src="{{ asset('assets/dist/img/'.$member->image) }}" alt="{{ $member->heading }}" class="rounded-full mx-auto" style="width:140px;height:140px;object-fit:cover;">
                        @endif
                        <div style="font-weight:700;margin-top:0.5rem;">{{ $member->heading }}</div>
                        @if($member->sub_heading)<div style="font-size:13px;color:#666;">{{ $member->sub_heading }}</div>@endif
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<x-public-footer />
</div>
@endsection
