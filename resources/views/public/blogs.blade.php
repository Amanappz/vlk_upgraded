@extends('layouts.app')
@section('title', 'Our Clients - Visual Learning Kids')
@section('content')
<div style="width:100%;overflow-x:hidden;font-family:'Nanum Gothic',sans-serif;color:#262626;">
<x-public-navbar />
<div style="height:90px;"></div>

<section class="py-[3rem] mt-[1.5rem] md:mt-[1rem]">
    <div class="container mx-auto px-[15px]" style="max-width:1200px;">
        <div class="mb-[1.5rem]">
            <h2 style="color:#22C284;font-weight:700;font-size:28px;">Our Clients</h2>
        </div>

        @if($blog_folders->count())
        <div class="my-[1.5rem] py-[1rem]">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-[1rem]">
                @foreach($blog_folders as $folder)
                    <a href="{{ url('folder-blogs/'.$folder->id) }}"
                       class="flex items-center gap-[8px] px-[12px] py-[10px] rounded-[6px] border border-[#E5E5E5] bg-white hover:border-[#22C284]"
                       style="color:#262626;text-decoration:none;">
                        <i class="fa fa-folder-o" style="color:#22C284;"></i>
                        <span style="font-size:14px;font-weight:600;">{{ \Illuminate\Support\Str::limit($folder->folder_name, 50) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        @if($blogs->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-[1.5rem]">
            @foreach($blogs as $blog)
                @php $media = $blog->BlogMedia->first(); @endphp
                <a href="{{ url('blog/'.$blog->id) }}"
                   class="relative block overflow-hidden rounded-[6px]"
                   style="height:232px;background:#000;transition:transform .5s ease;text-decoration:none;"
                   onmouseover="this.style.transform='scale(1.05)'"
                   onmouseout="this.style.transform='scale(1)'">
                    @if($media)
                        <img loading="lazy" class="w-full h-full" src="{{ asset('blog-images/'.$media->media) }}" alt="{{ $blog->heading }}" style="object-fit:cover;">
                    @endif
                    <div class="absolute inset-0 flex flex-col justify-end p-[1.25rem]"
                         style="background:linear-gradient(to top, rgba(0,0,0,0.75), rgba(0,0,0,0) 70%);color:#fff;">
                        <p style="font-size:12px;font-weight:600;margin-bottom:4px;">{{ $blog->created_at?->format('F d, Y') }}</p>
                        <h5 style="font-size:18px;font-weight:700;margin-bottom:8px;">{{ $blog->heading }}</h5>
                        <span style="color:#22C284;font-size:14px;font-weight:700;">Read more &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-[2rem]">{{ $blogs->links() }}</div>
        @else
        <p style="color:#666;">No posts yet.</p>
        @endif
    </div>
</section>

<x-public-footer />
</div>
@endsection
