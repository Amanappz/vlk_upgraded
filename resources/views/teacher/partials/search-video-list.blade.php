@foreach($video_lists['videos_lists'] as $key => $video_list)
@if(isset($video_list->items[0]))
<div class="w-full sm:w-6/12 md:w-4/12 mt-[3rem] px-[15px]">
    <div>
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
