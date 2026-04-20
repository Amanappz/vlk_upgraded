@extends('layouts.app')
@section('title', $blog->heading.' - Visual Learning Kids')
@section('content')
<div style="width:100%;overflow-x:hidden;font-family:'Nanum Gothic',sans-serif;color:#262626;">
<x-public-navbar />
<div style="height:90px;"></div>

<section class="py-[3rem] mt-[1.5rem] md:mt-[1rem]">
    <div class="container mx-auto px-[15px]" style="max-width:1200px;">
        <a href="{{ url('blogs') }}" style="color:#22C284;font-size:14px;font-weight:600;text-decoration:none;">&larr; All posts</a>

        <div class="mt-[1rem]">
            <h1 style="font-size:35px;font-weight:700;margin-bottom:8px;word-break:break-word;">{{ $blog->heading }}</h1>
            @if($blog->sub_heading)
                <div class="pb-[0.75rem]" style="font-weight:700;color:#22C284;font-size:13px;text-transform:uppercase;display:inline-block;">
                    <span>{{ $blog->sub_heading }}</span>
                </div>
            @endif
            <p style="color:#888;font-size:13px;">{{ $blog->created_at?->format('F d, Y') }}</p>
        </div>

        @if($blog->BlogMedia->count())
        <div class="mt-[1.5rem] mb-[1.5rem]">
            <div x-data="{ idx:0, total: {{ $blog->BlogMedia->count() }} }" class="relative">
                @foreach($blog->BlogMedia as $i => $media)
                    <div x-show="idx==={{ $i }}" class="w-full">
                        @if($media->media_type === 'image')
                            <img loading="lazy" src="{{ asset('blog-images/'.$media->media) }}" class="w-full" alt="" style="max-height:500px;object-fit:contain;background:#000;">
                        @elseif($media->media_type === 'video')
                            <video controls class="w-full" style="max-height:500px;background:#000;"><source src="{{ asset('blog-images/'.$media->media) }}"></video>
                        @endif
                    </div>
                @endforeach
                @if($blog->BlogMedia->count() > 1)
                    <button type="button" @click="idx = (idx - 1 + total) % total" class="absolute top-1/2 left-[10px] -translate-y-1/2" style="background:rgba(0,0,0,0.5);color:#fff;border:0;width:40px;height:40px;border-radius:50%;cursor:pointer;">&lsaquo;</button>
                    <button type="button" @click="idx = (idx + 1) % total" class="absolute top-1/2 right-[10px] -translate-y-1/2" style="background:rgba(0,0,0,0.5);color:#fff;border:0;width:40px;height:40px;border-radius:50%;cursor:pointer;">&rsaquo;</button>
                @endif
            </div>
        </div>
        @endif

        <div class="prose max-w-none" style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;line-height:1.6;">
            {!! html_entity_decode($blog->content ?? '') !!}
        </div>
    </div>
</section>

<x-public-footer />
</div>
@endsection
