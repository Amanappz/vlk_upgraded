@extends('layouts.teacher')

@section('teacher-content')
<input type="hidden" name="" id="next-page-token" value="{{ $video_lists['next_page_token'] }}">

<section class="pb-[3rem] pt-[1rem] sm:py-[3rem] mt-[1rem] lg:mt-[1.5rem]">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        {{-- Breadcrumb + Search row --}}
        <div class="flex flex-wrap items-center">
            <div class="w-full sm:w-1/2 pl-0">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="flex flex-wrap list-none py-[0.75rem] pl-0 mb-[1rem] bg-transparent rounded">
                            <li class="pr-0"><a href="#" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">Login</a></li>
                            <li class="before:content-['/'] before:px-[0.5rem] before:text-[#262626]"><a href="{{ url('teacher/dashboard') }}" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">Teacher</a></li>
                            <li class="before:content-['/'] before:px-[0.5rem] before:text-[#262626] text-[#22C284] font-[600]">Home</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="w-full sm:w-1/2 md:w-5/12 lg:w-4/12 sm:ml-auto pr-0">
                <div class="ml-auto flex items-center w-full">
                    <input type="text" class="flex-1 bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-l-[.85rem] px-[12px] placeholder:text-[#bfbfbf] placeholder:font-['Nanum_Gothic',sans-serif] placeholder:font-[500] focus:outline-none focus:border-[#22C284]" placeholder="Search..." id="search"
                        onkeyup="if(event.keyCode===13){var v=this.value;if(v){document.getElementById('loading-overlay').style.display='flex';renderVideoList('search',v);}}"
                    >
                    <button type="button" class="bg-[#22C284] h-[50px] w-[50px] min-w-[50px] p-0 text-center rounded-r-[.85rem] flex items-center justify-center border border-[#22C284]" id="search-btn">
                        <img loading="lazy" src="{{ asset('assets/dist/img/search.svg') }}" class="w-[22px] h-auto">
                    </button>
                </div>
            </div>
        </div>

        {{-- Trending Videos --}}
        <div class="mt-[1rem] lg:mt-[3rem] pb-[1.5rem] lg:pb-[3rem]">
            <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800]">Trending Videos</h2>
            <div class="flex flex-wrap xl:mx-[3rem]" id="video-lists">
                {{-- Loading spinner --}}
                <div class="w-full text-center py-8" id="loading-overlay" style="display:none;">
                    <div class="inline-block w-8 h-8 border-4 border-[#22C284] border-t-transparent rounded-full animate-spin"></div>
                </div>

                @foreach($video_lists['videos_lists'] as $key => $video_list)
                @if(isset($video_list->items[0]))
                <div class="w-full sm:w-6/12 md:w-4/12 mt-[3rem] px-[15px]">
                    <div>
                        {{-- Video thumbnail with background image --}}
                        <div class="w-full h-[250px] relative bg-[#F1F9FF] overflow-hidden">
                            <img loading="lazy" src="{{ $video_list->items[0]->snippet->thumbnails->medium->url }}" alt="{{ $video_list->items[0]->snippet->title }}" class="w-full h-full object-contain">
                            <a href="{{ url('video') }}/{{ $video_list->items[0]->id }}/{{'show'}}/0" class="absolute w-full h-full top-0 left-0 flex items-center justify-center">
                                <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Play.svg') }}" class="w-[65px] h-auto">
                            </a>
                        </div>
                        <h4 class="text-[#262626] text-[18px] font-['Nanum_Gothic',sans-serif] font-[800] mt-[12px] mb-[6px]">{{ \Illuminate\Support\Str::limit($video_list->items[0]->snippet->title, 30, ' ...') }}</h4>
                        <span class="block font-['Nanum_Gothic',sans-serif] font-[500] text-[14px] mb-[6px]">{{ $video_list->items[0]->snippet->channelTitle }}</span>
                        <p class="mb-0 text-[#262626] font-['Nanum_Gothic',sans-serif] font-[800]">
                            @php
                            $video_duration = convertYoutubeVideoDuration($video_list->items[0]->contentDetails->duration, $video_list->items[0]->id, null)
                            @endphp
                            {{ $video_duration }}
                            <span class="ml-[1rem] inline-flex items-center">
                                @php
                                $total_questions = countVideoQuestions($video_list->items[0]->id, null)
                                @endphp
                                @if($total_questions != false)
                                <img loading="lazy" src="{{ asset('assets/dist/img/question.svg') }}" class="mr-[0.25rem] inline">{{ $total_questions }}
                                @endif
                            </span>
                            <span class="ml-[1rem] inline-flex items-center">
                                <input type="checkbox" name="" class="mr-[0.25rem] action cursor-pointer" data-id="{{ $video_list->items[0]->id }}"> Action
                            </span>
                        </p>
                    </div>
                </div>
                {{-- Action menu (hidden by default, shown on checkbox click) --}}
                <div class="w-full" id="action-{{ $video_list->items[0]->id }}" style="display:none;">
                    <div>
                        <nav aria-label="breadcrumb">
                            <ol class="flex flex-wrap list-none p-[0.75rem] mb-[1rem] bg-transparent rounded">
                                <li><a href="{{ url('video') }}/{{ $video_list->items[0]->id }}/{{'add-question'}}/0" class="text-[#22C284] font-['Nanum_Gothic',sans-serif] font-[600] no-underline hover:underline">Add Question</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
            <br>
            <div class="flex justify-start max-sm:justify-center">
                <div id="see-more-div">
                    <button type="button" class="bg-[#22C284] text-white px-[3rem] py-[0.5rem] rounded font-[600] font-['Nanum_Gothic',sans-serif] text-[16px] mr-[1.5rem]" id="see-more-btn">
                        See more <span class="ml-2" id="see-more-loader" style="display:none;"><span class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin align-middle"></span></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function renderVideoList(type, value) {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var searchVal = document.getElementById('search').value;

    fetch("{{ url('teacher') }}/" + type + "?value=" + encodeURIComponent(value) + "&search=" + encodeURIComponent(searchVal), {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.status == true) {
            var videoLists = document.getElementById('video-lists');
            var loadingOverlay = document.getElementById('loading-overlay');
            if (type == 'search') {
                if (loadingOverlay) loadingOverlay.style.display = 'none';
                videoLists.innerHTML = data.data;
                document.getElementById('next-page-token').value = data.next_page_token;
            } else {
                videoLists.insertAdjacentHTML('beforeend', data.data);
                document.getElementById('next-page-token').value = data.next_page_token;
                document.getElementById('see-more-loader').style.display = 'none';
                document.getElementById('see-more-btn').disabled = false;
            }
            bindActionCheckboxes();
        }
    })
    .catch(function(err) {
        console.error('Error:', err);
        var loadingOverlay = document.getElementById('loading-overlay');
        if (loadingOverlay) loadingOverlay.style.display = 'none';
        document.getElementById('see-more-loader').style.display = 'none';
        document.getElementById('see-more-btn').disabled = false;
    });
}

document.getElementById('search-btn').addEventListener('click', function(e) {
    e.preventDefault();
    var searchValue = document.getElementById('search').value;
    if (searchValue) {
        document.getElementById('loading-overlay').style.display = 'flex';
        renderVideoList('search', searchValue);
    }
});

document.getElementById('see-more-btn').addEventListener('click', function() {
    var nextPageToken = document.getElementById('next-page-token').value;
    renderVideoList('see-more', nextPageToken);
    document.getElementById('see-more-loader').style.display = 'inline-block';
    this.disabled = true;
});

function bindActionCheckboxes() {
    document.querySelectorAll('.action').forEach(function(checkbox) {
        checkbox.addEventListener('click', function() {
            document.querySelectorAll('.action').forEach(function(cb) {
                if (cb !== checkbox) cb.checked = false;
            });
            // Hide all action menus
            document.querySelectorAll('[id^="action-"]').forEach(function(el) {
                el.style.display = 'none';
            });
            var videoId = this.getAttribute('data-id');
            var actionMenu = document.getElementById('action-' + videoId);
            if (actionMenu) {
                actionMenu.style.display = this.checked ? 'block' : 'none';
            }
        });
    });
}

bindActionCheckboxes();
</script>
@endpush
