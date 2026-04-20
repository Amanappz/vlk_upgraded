@extends('layouts.teacher')

@section('teacher-content')
<input type="hidden" name="" id="current-page" value="show">
<input type="hidden" name="" id="video-id" value="{{ $video_detail->items[0]->id }}">
<input type="hidden" name="" id="video_start_time" value="{{ isset($my_content->video_start_time) ? $my_content->video_start_time : '' }}">
<input type="hidden" name="" id="video_end_time" value="{{ isset($my_content->video_end_time) ? $my_content->video_end_time : '' }}">
<input type="hidden" name="" id="my-content-id" value="{{ isset($my_content->id) ? $my_content->id : '' }}">
<input type="hidden" name="" id="question-current-time" value="">
@php
    $content_id = isset($my_content->id) ? $my_content->id : 0;
@endphp

<section class="pb-[3rem] pt-[1rem] sm:py-[3rem] mt-[1rem] lg:mt-[1.5rem]">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        {{-- Breadcrumb --}}
        <div class="flex flex-wrap items-center">
            <div class="w-full sm:w-1/2 pl-0">
                <nav aria-label="breadcrumb">
                    <ol class="flex flex-wrap list-none py-[0.75rem] pl-0 mb-[1rem] bg-transparent">
                        <li><a href="#" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">Login</a></li>
                        <li class="before:content-['/'] before:px-[0.5rem] before:text-[#262626]"><a href="{{ url('teacher/dashboard') }}" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">Teacher</a></li>
                        <li class="before:content-['/'] before:px-[0.5rem] before:text-[#262626] text-[#22C284] font-[600]">Video</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="flex flex-wrap">
            {{-- Left: Video Player --}}
            <div class="w-full md:w-8/12 py-[0.5rem]">
                <div class="mt-[0.5rem] md:mt-[3rem] bg-black rounded overflow-hidden">
                    <div id="video-placeholder" class="w-full" style="min-height:365px;"></div>
                    {{-- Player controls --}}
                    <div class="flex flex-wrap items-center py-[0.75rem] px-[0.5rem] bg-[#262626]">
                        <div class="w-[50px]">
                            <button class="text-white p-[0.25rem]" id="play">
                                <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-vid-Play.svg') }}" class="w-[30px]">
                            </button>
                            <button class="text-white p-[0.25rem]" id="pause" style="display:none;">
                                <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Pause.svg') }}" class="w-[30px]">
                            </button>
                        </div>
                        <div class="flex-1 px-[0.5rem]">
                            <input type="range" id="progress-bar" value="0" min="0" max="" class="w-full h-[6px] cursor-pointer accent-[#22C284]">
                            <div class="relative w-full" id="markers"></div>
                        </div>
                        <div class="w-auto text-white text-[14px] font-['Nanum_Gothic',sans-serif]">
                            <span id="current-time" class="mr-[0.5rem]">0:00</span>
                            <span id="duration">0:00</span>
                        </div>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="flex flex-wrap py-[1rem] md:py-[0.75rem] gap-[0.5rem]">
                    <div>
                        <a href="{{ url('video') }}/{{ $video_detail->items[0]->id }}/add-question/{{ $content_id }}" class="no-underline">
                            <button type="button" class="border border-[#22C284] text-[#22C284] rounded px-[1.5rem] py-[0.5rem] font-[600] text-[14px] hover:bg-[#22C284] hover:text-white transition duration-200">Add Question</button>
                        </a>
                    </div>
                    <div>
                        <a href="{{ url('video') }}/{{ $video_detail->items[0]->id }}/add-question/{{ $content_id }}" class="no-underline">
                            <button type="button" class="border border-[#22C284] text-[#22C284] rounded px-[1.5rem] py-[0.5rem] font-[600] text-[14px] hover:bg-[#22C284] hover:text-white transition duration-200">Cut Video</button>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right: Video Details --}}
            <div class="w-full md:w-4/12 pt-0 pb-[0.75rem] md:py-[0.5rem] md:pl-[15px]">
                <div class="mt-[0.5rem] md:mt-[3rem]">
                    <h3 class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[800] text-[24px]">{{ \Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title, 30, ' ...') }}</h3>
                    <span class="block text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500] text-[14px] mb-[0.5rem]">{{ $video_detail->items[0]->snippet->channelTitle }}</span>
                    <h4 class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[700] pt-[0.25rem]">Duration</h4>
                    <span id="video-duration" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[500]"></span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .timedQuestion { position: absolute; width: 12px; height: 12px; background: #22C284; border-radius: 50%; top: -6px; cursor: pointer; z-index: 10; }
    #progress-bar { -webkit-appearance: none; appearance: none; background: #555; border-radius: 4px; outline: none; }
    #progress-bar::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 14px; height: 14px; border-radius: 50%; background: #22C284; cursor: pointer; }
</style>
@endpush

@push('scripts')
<script>
var base_path = document.querySelector('meta[name="base-url"]').getAttribute('content');
var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var video_id = document.getElementById('video-id').value;
var start_time = document.getElementById('video_start_time').value;
var end_time = document.getElementById('video_end_time').value;
var total_time, player, time_update_interval = 0;
var video_duration, video_current_time, video_played = 0;
var question_timing_array = [], question_id_array = [], questions_in_seconds = [];

function renderMarkers(key, value) {
    question_id_array.push(value['id']);
    question_timing_array.push(value['question_timing']);
    var parts = value['question_timing'].split(':');
    var showTime = parts[1] + ':' + parts[2];
    var afterDivide = value['video_duration'] / 95.5;
    var seconds = (+parts[0]) * 3600 + (+parts[1]) * 60 + (+parts[2]);
    questions_in_seconds.push(seconds);
    var marker = document.createElement('a');
    marker.className = 'timedQuestion';
    marker.title = showTime;
    marker.style.left = (seconds / afterDivide) + '%';
    document.getElementById('markers').appendChild(marker);
}

function loadMarkers() {
    fetch(base_path + 'get-added-questions/' + video_id + '?content_id=' + (document.getElementById('my-content-id').value || ''), {
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.status && data.questions) {
            data.questions.forEach(function(v, k) { renderMarkers(k, v); });
        }
    });
}

var tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
document.head.appendChild(tag);

function onYouTubeIframeAPIReady() {
    var playerVars = { color: 'white', iv_load_policy: 3, autoplay: 0, controls: 0, annotations: 0, related: 0, modestbranding: 0 };
    if (start_time && end_time) { playerVars.start = start_time; playerVars.end = end_time; }
    player = new YT.Player('video-placeholder', {
        width: '100%', height: 365, videoId: video_id, playerVars: playerVars,
        events: { onReady: initialize, onStateChange: onPlayerStateChange }
    });
}

function initialize() {
    if (start_time && end_time) {
        total_time = end_time - start_time;
        video_duration = total_time;
        document.getElementById('progress-bar').min = 0;
        document.getElementById('progress-bar').max = total_time;
    } else {
        video_duration = player.getDuration();
    }
    updateTimerDisplay(); updateProgressBar();
    clearInterval(time_update_interval);
    time_update_interval = setInterval(function() { updateTimerDisplay(); updateProgressBar(); }, 1000);
    loadMarkers();
}

function onPlayerStateChange(event) {
    if (event.data == YT.PlayerState.PLAYING) {
        if (video_played == 0) {
            fetch(base_path + 'video-stats', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }, body: JSON.stringify({ video_id: video_id }) });
            video_played++;
        }
        document.getElementById('play').style.display = 'none';
        document.getElementById('pause').style.display = '';
    } else {
        document.getElementById('play').style.display = '';
        document.getElementById('pause').style.display = 'none';
    }
}

function updateTimerDisplay() {
    if (!player || !player.getCurrentTime) return;
    var ct = (start_time && end_time) ? Number(player.getCurrentTime()) - Number(start_time) : player.getCurrentTime();
    if (ct < 0) ct = 0;
    document.getElementById('current-time').textContent = formatTime(ct);
    var dur = (start_time && end_time) ? total_time : player.getDuration();
    document.getElementById('duration').textContent = formatTime(dur);
    document.getElementById('video-duration').textContent = formatTime(dur);
}

function updateProgressBar() {
    if (!player || !player.getCurrentTime) return;
    if (start_time && end_time) {
        document.getElementById('progress-bar').value = player.getCurrentTime() - start_time;
    } else {
        document.getElementById('progress-bar').value = (player.getCurrentTime() / player.getDuration()) * 100;
    }
}

function formatTime(time) {
    time = Math.round(Number(time));
    var m = Math.floor(time / 60), s = time - m * 60;
    return m + ":" + (s < 10 ? '0' + s : s);
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('play').addEventListener('click', function() { player.playVideo(); });
    document.getElementById('pause').addEventListener('click', function() { player.pauseVideo(); });
    document.getElementById('progress-bar').addEventListener('mouseup', function(e) {
        var newTime = (start_time && end_time) ? Number(e.target.value) + Number(start_time) : player.getDuration() * (e.target.value / 100);
        player.seekTo(newTime);
    });
});

window.addEventListener('load', function() { if (typeof player === 'undefined' || !player) onYouTubeIframeAPIReady(); });
</script>
@endpush
