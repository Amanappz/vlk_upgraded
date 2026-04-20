@extends('layouts.teacher')
@section('title', 'Tutorials - VLK')
@section('teacher-content')
<section class="py-[2rem]" x-data="{ activeVideo: null }">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        <h1 style="font-size:28px;font-weight:700;color:#262626;margin-bottom:1rem;">Tutorial Videos</h1>

        @if(empty($videos))
            <p style="color:#666;">No tutorial videos yet.</p>
        @else
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-[1.5rem]">
                @foreach($videos as $v)
                    @php
                        $vid = $v['video_url'] ?? '';
                        if(preg_match('~v=([\w-]{6,})~', $vid, $m)) $youtubeId = $m[1];
                        elseif(preg_match('~youtu\.be/([\w-]{6,})~', $vid, $m)) $youtubeId = $m[1];
                        else $youtubeId = $vid;
                    @endphp
                    <div class="bg-white rounded shadow overflow-hidden">
                        <div class="relative cursor-pointer" style="background:#000;aspect-ratio:16/9;" @click="activeVideo='{{ $youtubeId }}'">
                            <img loading="lazy" src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg" alt="{{ $v['title'] ?? 'Tutorial' }}" class="w-full h-full" style="object-fit:cover;">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div style="background:rgba(34,194,132,0.9);width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                    <i class="fa fa-play" style="color:#fff;font-size:24px;margin-left:4px;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-[1rem]">
                            <h3 style="font-size:16px;font-weight:700;margin-bottom:4px;">{{ $v['title'] ?? 'Tutorial' }}</h3>
                            @if(!empty($v['description']))
                                <p style="font-size:13px;color:#666;margin:0;">{{ \Illuminate\Support\Str::limit($v['description'], 100) }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Modal player --}}
        <div x-show="activeVideo" x-transition class="fixed inset-0 z-50 flex items-center justify-center" style="background:rgba(0,0,0,0.85);" @click.self="activeVideo=null">
            <div class="relative w-full max-w-[900px] mx-[15px]" style="aspect-ratio:16/9;">
                <button type="button" @click="activeVideo=null" class="absolute -top-[40px] right-0" style="background:transparent;color:#fff;border:0;font-size:28px;cursor:pointer;">&times;</button>
                <template x-if="activeVideo">
                    <iframe :src="'https://www.youtube.com/embed/'+activeVideo+'?autoplay=1'" class="w-full h-full" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                </template>
            </div>
        </div>
    </div>
</section>
@endsection
