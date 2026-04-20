@extends('layouts.teacher')

@section('teacher-content')
<input type="hidden" name="" id="user-id" value="{{ Auth::user()->id }}">

<section class="pb-[3rem] pt-[1rem] sm:py-[3rem] mt-[1rem] lg:mt-[1.5rem]">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        {{-- Search --}}
        <div class="flex flex-wrap items-center">
            <div class="w-full sm:w-1/2 md:w-5/12 lg:w-4/12 sm:ml-auto pr-0">
                <div class="ml-auto flex items-center w-full">
                    <input type="text" class="flex-1 bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-l-[.85rem] px-[12px] placeholder:text-[#bfbfbf] placeholder:font-['Nanum_Gothic',sans-serif] placeholder:font-[500] focus:outline-none focus:border-[#22C284]" placeholder="Search..." id="search">
                    <button type="button" class="bg-[#22C284] h-[50px] w-[50px] min-w-[50px] p-0 text-center rounded-r-[.85rem] flex items-center justify-center border border-[#22C284]" id="search-btn">
                        <img loading="lazy" src="{{ asset('assets/dist/img/search.svg') }}" class="w-[22px] h-auto">
                    </button>
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800] mt-[1rem]">Teacher's Videos</h2>
        </div>

        {{-- Videos grid --}}
        <div class="mt-0 pb-[1.5rem] lg:pb-[3rem]">
            <div class="flex flex-wrap xl:mx-[3rem]" id="video-list">
                @if($video_details_data && count($video_details_data) > 0)
                @foreach($video_details_data as $key => $video_detail)
                @if(isset($video_detail->id))
                @php
                    $content_id = $other_contents[$key]['id'] ?? 0;
                @endphp
                <div class="w-full sm:w-6/12 md:w-4/12 mt-[3rem] px-[15px] sub_div">
                    <div>
                        <div class="w-full h-[250px] relative bg-[#F1F9FF] overflow-hidden">
                            <img loading="lazy" src="{{ $video_detail->snippet->thumbnails->medium->url }}" alt="{{ $video_detail->snippet->title }}" class="w-full h-full object-contain">
                            <a href="{{ url('video') }}/{{ $video_detail->id }}/show-other-content/{{ $content_id }}" class="absolute w-full h-full top-0 left-0 flex items-center justify-center">
                                <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Play.svg') }}" class="w-[65px] h-auto">
                            </a>
                        </div>
                        <h4 class="text-[#262626] text-[18px] font-['Nanum_Gothic',sans-serif] font-[800] mt-[12px] mb-[6px]">{{ \Illuminate\Support\Str::limit($video_detail->snippet->title, 30, ' ...') }}</h4>
                        <span class="block font-['Nanum_Gothic',sans-serif] font-[500] text-[14px] mb-[6px]">{{ $video_detail->snippet->channelTitle }}</span>
                        <p class="mb-0 text-[#262626] font-['Nanum_Gothic',sans-serif] font-[800]">
                            @php
                            $video_duration = convertYoutubeVideoOtherDuration($video_detail->contentDetails->duration, $video_detail->id, $other_contents[$key]['id'])
                            @endphp
                            {{ $video_duration }}
                            <span class="ml-[1rem] inline-flex items-center">
                                @php
                                $total_questions = countOtherVideoQuestions($video_detail->id, $other_contents[$key]['id'])
                                @endphp
                                @if($total_questions != false)
                                <img loading="lazy" src="{{ asset('assets/dist/img/question.svg') }}" class="mr-[0.25rem] inline">{{ $total_questions }}
                                @endif
                            </span>
                            <span class="ml-[1rem] inline-flex items-center">
                                <input type="checkbox" name="copy_content" class="mr-[0.25rem] action cursor-pointer" data-id="{{ $content_id }}" data-time="{{ $video_duration }}" data-checkbox-type="video"> Action
                            </span>
                        </p>
                    </div>
                </div>
                @endif
                @endforeach
                @else
                <div class="text-[#262626] font-['Nanum_Gothic',sans-serif]">Content not Found.</div>
                @endif
            </div>

            {{-- Copy action bar (appears when checkbox selected) --}}
            <div id="copy-action-bar" style="display:none;" class="mt-[1rem]">
                <nav>
                    <ol class="flex flex-wrap list-none p-[0.75rem] mb-[1rem] bg-transparent rounded">
                        <li><a href="javascript:void(0)" class="text-[#22C284] font-['Nanum_Gothic',sans-serif] font-[600] no-underline hover:underline cursor-pointer" id="copy-video-btn">Copy Video</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var video_id_array = [];
var video_duration_array = [];

// Checkbox handling
document.addEventListener('change', function(e) {
    if (e.target.name === 'copy_content') {
        var id = e.target.getAttribute('data-id');
        var time = e.target.getAttribute('data-time');
        if (e.target.checked) {
            video_id_array.push(id);
            video_duration_array.push(time);
        } else {
            var idx = video_id_array.indexOf(id);
            if (idx > -1) { video_id_array.splice(idx, 1); video_duration_array.splice(idx, 1); }
        }
        document.getElementById('copy-action-bar').style.display = video_id_array.length > 0 ? 'block' : 'none';
    }
});

// Copy video
document.getElementById('copy-video-btn').addEventListener('click', function() {
    if (video_id_array.length === 0) return;
    this.style.pointerEvents = 'none';

    fetch("{{ url('copy-other-video') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
        body: JSON.stringify({ video_id_array: video_id_array, video_duration_array: video_duration_array })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        alert(data.message);
        video_id_array = [];
        video_duration_array = [];
        document.getElementById('copy-action-bar').style.display = 'none';
        document.querySelectorAll('input[name="copy_content"]').forEach(function(cb) { cb.checked = false; });
        document.getElementById('copy-video-btn').style.pointerEvents = 'auto';
    });
});

// Client-side search filter
document.getElementById('search-btn').addEventListener('click', function() {
    searchTable(document.getElementById('search').value);
});
document.getElementById('search').addEventListener('keyup', function(e) {
    if (this.value.length <= 0 || e.keyCode === 13) searchTable(this.value);
});

function searchTable(value) {
    document.querySelectorAll('.sub_div').forEach(function(el) {
        if (el.textContent.toLowerCase().indexOf(value.toLowerCase()) >= 0) {
            el.style.display = '';
        } else {
            el.style.display = 'none';
        }
    });
}
</script>
@endpush
