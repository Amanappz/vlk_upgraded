@extends('layouts.teacher')

@section('teacher-content')
<input type="hidden" name="" id="current-folder-id" value="{{ $folder_id }}">
<input type="hidden" name="" id="user-id" value="{{ Auth::user()->id }}">

<section class="pb-[3rem] pt-[1rem] sm:py-[3rem] mt-[1rem] lg:mt-[1.5rem]">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        {{-- Breadcrumb --}}
        <div class="flex flex-wrap items-center">
            <div class="w-full sm:w-1/2 pl-0">
                <nav aria-label="breadcrumb">
                    <ol class="flex flex-wrap list-none py-[0.75rem] pl-0 mb-[1rem] bg-transparent">
                        <li><a href="{{ url('teacher/curriculum') }}" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">Curriculums</a></li>
                        @foreach(array_reverse($parent_folders) as $parent_folder)
                        @if($parent_folder)
                        <li class="before:content-['/'] before:px-[0.5rem] before:text-[#262626]">
                            <a href="{{ url('curriculum') }}/{{ $parent_folder->id }}" title="{{ $parent_folder->folder_name }}" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">{{ \Illuminate\Support\Str::limit($parent_folder->folder_name, 20, '....') }}</a>
                        </li>
                        @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>

        <div class="mt-[1rem] lg:mt-[3rem] pb-[1.5rem] lg:pb-[3rem]">
            {{-- Sub-folders --}}
            @if($folders && count($folders) > 0)
            <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800]">Folders</h2>
            <div class="my-[1rem] py-[0.75rem]">
                <div class="flex flex-wrap">
                    @php $folder_exist = false; @endphp
                    @foreach($folders as $key => $folder)
                    @php $folder_exist = true; @endphp
                    <div class="w-full sm:w-6/12 md:w-3/12 mt-[0.5rem] px-[15px]">
                        <div class="flex items-center p-[12px] text-left border border-[#22C284] rounded-[.25rem] transition duration-200 h-full hover:bg-[#22C284] group/folder">
                            <span class="text-[#22C284] text-[25px] group-hover/folder:text-white transition duration-200"><i class="fa fa-folder-o"></i></span>
                            <a href="{{ url('curriculum') }}/{{ $folder['id'] }}" title="{{ $folder['folder_name'] }}" class="no-underline text-[#22C284] text-[18px] font-['Nanum_Gothic',sans-serif] font-[800] pl-[9px] flex-1 group-hover/folder:text-white transition duration-200">{{ \Illuminate\Support\Str::limit($folder['folder_name'], 20, '....') }}</a>
                        </div>
                    </div>
                    @endforeach
                    @if(!$folder_exist)
                    <div class="w-full sm:w-6/12 md:w-3/12 mt-[0.5rem] px-[15px]">
                        <h5 class="text-[#262626] font-['Nanum_Gothic',sans-serif]">Folders not found.</h5>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Files --}}
            @if($content_files && count($content_files) > 0)
            <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800]">Files</h2>
            <div class="flex flex-wrap xl:mx-[3rem]">
                @foreach($content_files as $key => $content_file)
                @php
                    $file_extension = substr($content_file['file'], strpos($content_file['file'], "."));
                    if($file_extension == '.pdf')
                        $file_icon_url = asset('assets/dist/img/admin').'/pdf-file-icon.svg';
                    elseif($file_extension == '.docx' || $file_extension == '.doc')
                        $file_icon_url = asset('assets/dist/img/admin').'/docx-file-icon.png';
                    elseif($file_extension == '.ppt' || $file_extension == '.pptx')
                        $file_icon_url = asset('assets/dist/img/admin').'/ppt-file-icon.png';
                    elseif($file_extension == '.xls' || $file_extension == '.xlsx')
                        $file_icon_url = asset('assets/dist/img/admin').'/xls-file-icon.png';
                    elseif(in_array($file_extension, ['.png','.PNG','.jpeg','.jpg']))
                        $file_icon_url = asset('admin/files').'/'.$content_file['file'];
                    else
                        $file_icon_url = asset('admin/files').'/'.$content_file['file'];
                    $file_name = $content_file['file_name'] ?? $content_file['file'];
                @endphp
                <div class="w-full sm:w-6/12 md:w-4/12 mt-[3rem] px-[15px]">
                    <div class="flex items-center bg-white rounded shadow-sm border border-gray-200 p-[10px]">
                        <span class="w-[50px] h-[50px] flex-shrink-0 flex items-center justify-center">
                            <img loading="lazy" src="{{ $file_icon_url }}" class="max-w-full max-h-full">
                        </span>
                        <div class="flex justify-between pl-[8px] items-center flex-1 min-w-0">
                            @if($content_file['link'] ?? false)
                            <a href="{{ $content_file['link'] }}" target="_blank" class="text-[#262626] no-underline truncate"><span class="text-[14px] font-[600]">{{ $file_name }}</span></a>
                            @else
                            <a href="{{ asset('admin/files') }}/{{ $content_file['file'] }}" target="_blank" class="text-[#262626] no-underline truncate"><span class="text-[14px] font-[600]">{{ $file_name }}</span></a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Videos --}}
            @if($video_details && count($video_details) > 0)
            <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800] mt-[2rem]">Videos</h2>
            <div class="flex flex-wrap xl:mx-[3rem]">
                @foreach($video_details as $key => $video_detail)
                @if(isset($video_detail->items[0]))
                <div class="w-full sm:w-6/12 md:w-4/12 mt-[3rem] px-[15px]">
                    <div>
                        <div class="w-full h-[250px] relative bg-[#F1F9FF] overflow-hidden">
                            <img loading="lazy" src="{{ $video_detail->items[0]->snippet->thumbnails->medium->url }}" alt="{{ $video_detail->items[0]->snippet->title }}" class="w-full h-full object-contain">
                            <a href="{{ url('video') }}/{{ $video_detail->items[0]->id }}/show/{{ $content_ids[$key] ?? 0 }}" class="absolute w-full h-full top-0 left-0 flex items-center justify-center">
                                <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Play.svg') }}" class="w-[65px] h-auto">
                            </a>
                        </div>
                        <h4 class="text-[#262626] text-[18px] font-['Nanum_Gothic',sans-serif] font-[800] mt-[12px] mb-[6px]">{{ \Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title, 30, ' ...') }}</h4>
                        <span class="block font-['Nanum_Gothic',sans-serif] font-[500] text-[14px] mb-[6px]">{{ $video_detail->items[0]->snippet->channelTitle }}</span>
                        <p class="mb-0 text-[#262626] font-['Nanum_Gothic',sans-serif] font-[800]">
                            @php
                            $video_duration = convertCurriculumYoutubeVideoDuration($video_detail->items[0]->contentDetails->duration, $video_detail->items[0]->id, $content_ids[$key] ?? 0, $admin_ids[$key] ?? 0)
                            @endphp
                            {{ $video_duration }}
                            <span class="ml-[1rem] inline-flex items-center">
                                @php
                                $total_questions = countVideoQuestionsAdmin($video_detail->items[0]->id, $content_ids[$key] ?? 0, $admin_ids[$key] ?? 0)
                                @endphp
                                @if($total_questions != false)
                                <img loading="lazy" src="{{ asset('assets/dist/img/question.svg') }}" class="mr-[0.25rem] inline">{{ $total_questions }}
                                @endif
                            </span>
                            <span class="ml-[1rem] inline-flex items-center">
                                <input type="checkbox" name="copy_content" class="mr-[0.25rem] cursor-pointer" data-id="{{ $content_ids[$key] ?? 0 }}" data-time="{{ $video_duration }}"> Action
                            </span>
                        </p>
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            {{-- Copy action bar --}}
            <div id="copy-action-bar" style="display:none;" class="mt-[1rem]">
                <nav>
                    <ol class="flex flex-wrap list-none p-[0.75rem] mb-[1rem] bg-transparent rounded">
                        <li><a href="javascript:void(0)" class="text-[#22C284] font-['Nanum_Gothic',sans-serif] font-[600] no-underline hover:underline cursor-pointer" id="copy-video-btn">Copy Video</a></li>
                    </ol>
                </nav>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var video_id_array = [];
var video_duration_array = [];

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

document.getElementById('copy-video-btn')?.addEventListener('click', function() {
    if (video_id_array.length === 0) return;
    this.style.pointerEvents = 'none';
    fetch("{{ url('copy-video') }}", {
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
</script>
@endpush
