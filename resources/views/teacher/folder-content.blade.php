@extends('layouts.teacher')

@section('teacher-content')
<input type="hidden" name="" id="current-folder-id" value="{{ $folder_id }}">
<input type="hidden" name="" id="parent-folder-id" value="{{ $folder_id }}">
<input type="hidden" name="" id="user-id" value="{{ Auth::user()->id }}">
<input type="hidden" name="" id="edit-file-id" value="">

<section class="pb-[3rem] pt-[1rem] sm:py-[3rem] mt-[1rem] lg:mt-[1.5rem]">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        {{-- Breadcrumb + Search --}}
        <div class="flex flex-wrap items-center">
            <div class="w-full sm:w-1/2 pl-0">
                <nav aria-label="breadcrumb">
                    <ol class="flex flex-wrap list-none py-[0.75rem] pl-0 mb-[1rem] bg-transparent">
                        @foreach(array_reverse($parent_folders) as $parent_folder)
                        @if($parent_folder->id == 1)
                        <li class="first:before:hidden before:content-['/'] before:px-[0.5rem] before:text-[#262626]"><a href="{{ url('teacher/curriculum') }}" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">{{ $parent_folder->folder_name }}</a></li>
                        @else
                        <li class="before:content-['/'] before:px-[0.5rem] before:text-[#262626]"><a href="{{ url('teacher/folder') }}/{{ $parent_folder->id }}" title="{{ $parent_folder->folder_name }}" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">{{ \Illuminate\Support\Str::limit($parent_folder->folder_name, 20, '....') }}</a></li>
                        @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
            <div class="w-full sm:w-1/2 md:w-5/12 lg:w-4/12 sm:ml-auto pr-0">
                <div class="ml-auto flex items-center w-full">
                    <input type="text" class="flex-1 bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-l-[.85rem] px-[12px] placeholder:text-[#bfbfbf] placeholder:font-['Nanum_Gothic',sans-serif] placeholder:font-[500] focus:outline-none focus:border-[#22C284]" placeholder="Search..." id="search">
                    <button type="button" class="bg-[#22C284] h-[50px] w-[50px] min-w-[50px] p-0 text-center rounded-r-[.85rem] flex items-center justify-center border border-[#22C284]" id="search-btn">
                        <img loading="lazy" src="{{ asset('assets/dist/img/search.svg') }}" class="w-[22px] h-auto">
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-[1rem] lg:mt-[3rem] pb-[1.5rem] lg:pb-[3rem]">
            {{-- Sub-folders --}}
            @if($folders && count($folders) > 0)
            <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800]">Folders</h2>
            <div class="my-[1rem] py-[0.75rem]">
                <div class="flex flex-wrap">
                    @foreach($folders as $key => $folder)
                    <div class="w-full sm:w-6/12 md:w-3/12 mt-[0.5rem] px-[15px]">
                        <div class="flex items-center p-[12px] text-left border border-[#22C284] rounded-[.25rem] transition duration-200 h-full hover:bg-[#22C284] group/folder">
                            <input type="checkbox" name="action-checkbox" data-checkbox-type="folder" data-id="{{ $folder['id'] }}" class="folder_checkbox h-[21px] w-[21px] shadow-[0_0_3px_0_#22c284] flex-shrink-0">
                            <a href="{{ url('teacher/folder') }}/{{ $folder['id'] }}" title="{{ $folder['folder_name'] }}" class="no-underline text-[#22C284] text-[18px] font-['Nanum_Gothic',sans-serif] font-[800] pl-[9px] flex-1 group-hover/folder:text-white transition duration-200">{{ \Illuminate\Support\Str::limit($folder['folder_name'], 20, '....') }}</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Files --}}
            <div class="flex flex-wrap mt-[3rem] items-center">
                <div class="w-6/12 md:w-9/12 lg:w-10/12 sm:w-7/12">
                    <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800]">Files</h2>
                </div>
                <div class="w-6/12 md:w-3/12 lg:w-2/12 sm:w-5/12">
                    <input type="file" id="file" class="block w-full text-[14px] file:bg-[#22C284] file:text-white file:border-0 file:px-[1.5rem] file:py-[0.25rem] file:rounded file:cursor-pointer file:font-[600]" onchange="uploadFile(this)">
                </div>
            </div>

            @if($my_content_files && count($my_content_files) > 0)
            <div class="flex flex-wrap xl:mx-[3rem]" id="files_list">
                @foreach($my_content_files as $key => $content_file)
                @php
                    $file_extension = substr($content_file['file'], strpos($content_file['file'], "."));
                    if($file_extension == '.docx' || $file_extension == '.doc')
                        $file_icon_url = asset('assets/dist/img/admin').'/docx-file-icon.png';
                    elseif($file_extension == '.pdf')
                        $file_icon_url = asset('assets/dist/img/admin').'/pdf-file-icon.svg';
                    elseif($file_extension == '.ppt' || $file_extension == '.pptx')
                        $file_icon_url = asset('assets/dist/img/admin').'/ppt-file-icon.png';
                    else
                        $file_icon_url = asset('teacher/files').'/'.$content_file['file'];
                    $file_name = $content_file['file_name'] ?: $content_file['file'];
                @endphp
                <div class="w-full sm:w-6/12 md:w-4/12 mt-[3rem] px-[15px]">
                    <div class="flex items-center bg-white rounded shadow-sm border border-gray-200 p-[10px]">
                        <span class="w-[50px] h-[50px] flex-shrink-0 flex items-center justify-center">
                            <img loading="lazy" src="{{ $file_icon_url }}" class="max-w-full max-h-full">
                        </span>
                        <div class="flex justify-between pl-[8px] items-center flex-1 min-w-0">
                            @if($content_file['link'])
                            <a href="{{ $content_file['link'] }}" target="_blank" class="text-[#262626] no-underline truncate"><span class="text-[14px] font-[600]">{{ $file_name }}</span></a>
                            @else
                            <span class="text-[14px] font-[600] text-[#262626] truncate">{{ $file_name }}</span>
                            @endif
                            <span class="flex items-center gap-[6px] ml-[8px] flex-shrink-0">
                                <input type="checkbox" name="action-checkbox" class="files_checkbox" data-id="{{ $content_file['id'] }}" data-checkbox-type="files">
                                <a href="{{ asset('teacher/files') }}/{{ $content_file['file'] }}" target="_blank">
                                    <i class="fa fa-eye cursor-pointer text-black"></i>
                                </a>
                                <i class="fa fa-edit edit-file-name-modal cursor-pointer" data-id="{{ $content_file['id'] }}" data-file-name="{{ $file_name }}"></i>
                                <i class="fa fa-trash delete_file cursor-pointer" data-id="{{ $content_file['id'] }}"></i>
                                <i class="fa fa-plus assign_file cursor-pointer" title="Assign to Students" data-file-id="{{ $content_file['id'] }}"></i>
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="mt-[1rem] text-[#262626] font-['Nanum_Gothic',sans-serif]">Files not found.</div>
            @endif

            {{-- Videos --}}
            @if($video_details && count($video_details) > 0)
            <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800] mt-[2rem]">Videos</h2>
            <div class="flex flex-wrap xl:mx-[3rem]" id="video-lists">
                @foreach($video_details as $key => $video_detail)
                @if(isset($video_detail->items[0]))
                @php
                    $content_id = $my_contents[$key]['id'] ?? 0;
                @endphp
                <div class="w-full sm:w-6/12 md:w-4/12 mt-[3rem] px-[15px]">
                    <div>
                        <div class="w-full h-[250px] relative bg-[#F1F9FF] overflow-hidden">
                            <img loading="lazy" src="{{ $video_detail->items[0]->snippet->thumbnails->medium->url }}" alt="{{ $video_detail->items[0]->snippet->title }}" class="w-full h-full object-contain">
                            <a href="{{ url('video') }}/{{ $video_detail->items[0]->id }}/show/{{ $content_id }}" class="absolute w-full h-full top-0 left-0 flex items-center justify-center">
                                <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Play.svg') }}" class="w-[65px] h-auto">
                            </a>
                        </div>
                        <h4 class="text-[#262626] text-[18px] font-['Nanum_Gothic',sans-serif] font-[800] mt-[12px] mb-[6px]">{{ \Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title, 30, ' ...') }}</h4>
                        <span class="block font-['Nanum_Gothic',sans-serif] font-[500] text-[14px] mb-[6px]">{{ $video_detail->items[0]->snippet->channelTitle }}</span>
                        <p class="mb-0 text-[#262626] font-['Nanum_Gothic',sans-serif] font-[800]">
                            @php
                            $video_duration = convertYoutubeVideoDuration($video_detail->items[0]->contentDetails->duration, $video_detail->items[0]->id, $my_contents[$key]['id'])
                            @endphp
                            {{ $video_duration }}
                            <span class="ml-[1rem] inline-flex items-center">
                                @php
                                $total_questions = countVideoQuestions($video_detail->items[0]->id, $my_contents[$key]['id'])
                                @endphp
                                @if($total_questions != false)
                                <img loading="lazy" src="{{ asset('assets/dist/img/question.svg') }}" class="mr-[0.25rem] inline">{{ $total_questions }}
                                @endif
                            </span>
                            <span class="ml-[1rem] inline-flex items-center">
                                <input type="checkbox" name="action-checkbox" class="mr-[0.25rem] action cursor-pointer" data-id="{{ $video_detail->items[0]->id }}" data-checkbox-type="video" data-content-id="{{ $my_contents[$key]['id'] }}"> Action
                            </span>
                            @if($total_questions != false)
                            <span class="ml-[1rem]">
                                <a href="{{ url('video') }}/{{ $video_detail->items[0]->id }}/present/{{ $content_id }}" class="no-underline text-[#22C284]">Present</a>
                            </span>
                            @endif
                        </p>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>

{{-- Edit File Name Modal --}}
<div id="edit-file-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" style="display:none;">
    <div class="bg-white rounded-lg w-full max-w-[500px] mx-[15px]">
        <div class="flex justify-between items-center p-[1rem] border-b">
            <h4 class="text-[18px] font-[700]">Edit</h4>
            <button type="button" onclick="document.getElementById('edit-file-modal').style.display='none'" class="text-[24px] leading-none">&times;</button>
        </div>
        <div class="p-[1rem]">
            <div class="mb-[1rem]">
                <label class="block text-[14px] font-[600] mb-[4px]">File Name(*)</label>
                <input type="text" id="edit-file-text" class="w-full border border-gray-300 rounded px-[12px] py-[8px] focus:outline-none focus:border-[#22C284]" placeholder="Enter File name">
            </div>
            <div class="mb-[1rem]">
                <label class="block text-[14px] font-[600] mb-[4px]">Add Link</label>
                <input type="text" id="file-link" class="w-full border border-gray-300 rounded px-[12px] py-[8px] focus:outline-none focus:border-[#22C284]" placeholder="Enter Link">
            </div>
        </div>
        <div class="flex justify-end p-[1rem] border-t">
            <button type="button" class="bg-[#22C284] text-white px-[1.5rem] py-[0.5rem] rounded font-[600]" id="edit-file-name-btn">Update</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function uploadFile(input) {
    if (input.files && input.files[0]) {
        var formData = new FormData();
        formData.append('file', input.files[0]);
        formData.append('folder_id', document.getElementById('current-folder-id').value);
        fetch("{{ url('upload-file') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(function(r) { return r.json(); })
        .then(function(data) { if (data.status) { alert(data.message); location.reload(); } });
    }
}

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('delete_file')) {
        if (confirm('Are you sure you want to delete this file?')) {
            fetch("{{ url('delete-file') }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify({ file_id: e.target.getAttribute('data-id') })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) { if (data.status) location.reload(); });
        }
    }
    if (e.target.classList.contains('edit-file-name-modal')) {
        document.getElementById('edit-file-id').value = e.target.getAttribute('data-id');
        document.getElementById('edit-file-text').value = e.target.getAttribute('data-file-name');
        document.getElementById('file-link').value = e.target.getAttribute('data-file-link') || '';
        document.getElementById('edit-file-modal').style.display = 'flex';
    }
});

document.getElementById('edit-file-name-btn').addEventListener('click', function() {
    fetch("{{ url('edit-file') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
        body: JSON.stringify({ file_id: document.getElementById('edit-file-id').value, file_name: document.getElementById('edit-file-text').value, link: document.getElementById('file-link').value })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) { if (data.status) { document.getElementById('edit-file-modal').style.display = 'none'; location.reload(); } });
});
</script>
@endpush
