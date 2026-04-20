@extends('layouts.teacher')

@section('teacher-content')
<input type="hidden" name="" id="current-folder-id" value="1">
<input type="hidden" name="" id="user-id" value="{{ Auth::user()->id }}">
<input type="hidden" name="" id="edit-file-id" value="">

<section class="pb-[3rem] pt-[1rem] sm:py-[3rem] mt-[1rem] lg:mt-[1.5rem]">
    <div class="max-w-[1140px] mx-auto px-[15px]">
        {{-- Breadcrumb + Search row --}}
        <div class="flex flex-wrap items-center">
            <div class="w-full sm:w-1/2 pl-0">
                <nav aria-label="breadcrumb">
                    <ol class="flex flex-wrap list-none py-[0.75rem] pl-0 mb-[1rem] bg-transparent">
                        <li><a href="#" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">Login</a></li>
                        <li class="before:content-['/'] before:px-[0.5rem] before:text-[#262626]"><a href="{{ url('teacher/dashboard') }}" class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[600] no-underline">Teacher</a></li>
                        <li class="before:content-['/'] before:px-[0.5rem] before:text-[#262626] text-[#22C284] font-[600]">Curriculum</li>
                    </ol>
                </nav>
            </div>
            <div class="w-full sm:w-1/2 md:w-5/12 lg:w-4/12 sm:ml-auto pr-0">
                <div class="ml-auto flex items-center w-full">
                    <input type="text" class="flex-1 bg-[#F1F9FF] border border-[#22C284] h-[50px] rounded-l-[.85rem] px-[12px] placeholder:text-[#bfbfbf] placeholder:font-['Nanum_Gothic',sans-serif] placeholder:font-[500] focus:outline-none focus:border-[#22C284]" placeholder="Search...">
                    <button type="button" class="bg-[#22C284] h-[50px] w-[50px] min-w-[50px] p-0 text-center rounded-r-[.85rem] flex items-center justify-center border border-[#22C284]">
                        <img loading="lazy" src="{{ asset('assets/dist/img/search.svg') }}" class="w-[22px] h-auto">
                    </button>
                </div>
            </div>
        </div>

        {{-- Curriculum Cards (Elementary, Middle, High School) --}}
        <div class="flex flex-wrap pb-[1.5rem] md:pb-[3rem]">
            @foreach($curriculums as $curriculum)
            <div class="w-full sm:w-6/12 md:w-4/12 mt-[3rem] px-[15px] group">
                <div class="w-full h-auto bg-[#F2F2F1] p-[15px_12px] rounded-[0.75rem] transition duration-200 min-h-[240px] max-h-[250px] overflow-hidden group-hover:shadow-[0px_1px_9px_#b9b1b1]">
                    @if($curriculum['id'] == 1)
                    <img loading="lazy" src="{{ asset('assets/dist/img/Elimentary-School.png') }}" class="w-full h-auto">
                    @elseif($curriculum['id'] == 2)
                    <img loading="lazy" src="{{ asset('assets/dist/img/Middel_chool.png') }}" class="w-full h-auto">
                    @elseif($curriculum['id'] == 3)
                    <img loading="lazy" src="{{ asset('assets/dist/img/High-school.png') }}" class="w-full h-auto">
                    @else
                    <img loading="lazy" src="{{ asset('assets/dist/img/Elimentary-School.png') }}" class="w-full h-auto">
                    @endif
                </div>
                <div class="text-center mt-[1rem]">
                    <h4 class="text-[#262626] font-['Nanum_Gothic',sans-serif] font-[800] text-[22px] mb-[8px]">{{ $curriculum['folder_name'] }}</h4>
                    <a href="{{ url('curriculum') }}/{{ $curriculum['id'] }}" class="inline-block bg-[#22C284] text-white px-[3rem] py-[0.25rem] rounded font-['Nanum_Gothic',sans-serif] font-[600] text-[16px] no-underline hover:opacity-90 transition duration-200">View Content</a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- My Content + Teacher's Videos heading --}}
        <div>
            <ul class="inline-flex list-none p-0">
                <li class="pr-[60px]"><h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800] cursor-default">My Content</h2></li>
                <li><h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800] cursor-pointer hover:text-[#22C284] transition duration-200" onclick="window.open('{{ url('teacher/other-videos') }}', '_blank')">Teacher's Videos</h2></li>
            </ul>

            {{-- Folders --}}
            <div class="mt-[1rem] pt-[0.75rem]">
                <div class="flex flex-wrap">
                    @foreach($folders as $key => $folder)
                    <div class="w-full sm:w-6/12 md:w-3/12 my-[0.5rem] px-[15px]">
                        <div class="flex items-center p-[12px] text-left border border-[#22C284] rounded-[.25rem] transition duration-200 h-full hover:bg-[#22C284] group/folder">
                            <input type="checkbox" name="action-checkbox" data-checkbox-type="folder" data-id="{{ $folder['id'] }}" class="folder_checkbox h-[21px] w-[21px] shadow-[0_0_3px_0_#22c284] flex-shrink-0">
                            <a href="{{ url('teacher/folder') }}/{{ $folder['id'] }}" title="{{ $folder['folder_name'] }}" class="no-underline text-[#22C284] text-[18px] font-['Nanum_Gothic',sans-serif] font-[800] pl-[9px] flex-1 group-hover/folder:text-white transition duration-200">{{ \Illuminate\Support\Str::limit($folder['folder_name'], 20, '....') }}</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Files section --}}
        <div class="flex flex-wrap mt-[3rem] items-center">
            <div class="w-6/12 md:w-9/12 lg:w-10/12 sm:w-7/12">
                <h2 class="text-[#262626] text-[32px] font-['Nanum_Gothic',sans-serif] font-[800]">Files</h2>
            </div>
            <div class="w-6/12 md:w-3/12 lg:w-2/12 sm:w-5/12">
                <div>
                    <input type="file" id="file" class="block w-full text-[14px] file:bg-[#22C284] file:text-white file:border-0 file:px-[1.5rem] file:py-[0.25rem] file:rounded file:cursor-pointer file:font-[600]" onchange="uploadFile(this)">
                </div>
            </div>
        </div>

        @if($my_content_files && count($my_content_files) > 0)
        <div class="flex flex-wrap xl:mx-[3rem]" id="files_list">
            @foreach($my_content_files as $key => $content_file)
            @php
                $file_extension = substr($content_file['file'], strpos($content_file['file'], "."));
                if($file_extension == '.docx' || $file_extension == '.doc')
                    $file_icon_url = asset('assets/dist/img/admin').'/docx-file-icon.png';
                elseif($file_extension == '.ppt' || $file_extension == '.pptx')
                    $file_icon_url = asset('assets/dist/img/admin').'/ppt-file-icon.png';
                elseif($file_extension == '.pdf')
                    $file_icon_url = asset('assets/dist/img/admin').'/pdf-file-icon.svg';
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
                            <i class="fa fa-edit edit-file-name-modal cursor-pointer" data-id="{{ $content_file['id'] }}" data-file-name="{{ $file_name }}" data-file-link="{{ $content_file['link'] ?? '' }}"></i>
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

        {{-- Videos section --}}
        <div class="mt-[1rem] pb-[1.5rem] lg:pb-[3rem]">
            <div class="flex flex-wrap xl:mx-[3rem]">
                @if($video_details)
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
                @else
                <div class="text-[#262626] font-['Nanum_Gothic',sans-serif]">Content not Found.</div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Move to Folder Modal --}}
<div id="folder-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" style="display:none;" x-data x-cloak>
    <div class="bg-white rounded-lg w-full max-w-[800px] mx-[15px] py-[3rem] px-[1rem] md:px-[3rem]">
        <h3 class="text-[22px] font-['Nanum_Gothic',sans-serif] font-[800] text-[#262626] mb-[1rem]" id="folder-modal-heading">Move to Folder</h3>
        <div class="flex flex-wrap mb-[1rem]">
            <div class="w-full sm:w-4/12">
                <button type="button" class="bg-[#22C284] text-white rounded-[12px] h-[50px] px-[1rem] font-[600]" id="folder-back-btn">Back</button>
            </div>
        </div>
        <div class="flex flex-wrap">
            <div class="w-full sm:w-4/12">
                <div class="mt-[0.75rem] rounded-[12px] bg-[#F2F2F1] min-h-[310px] p-[1rem]" id="modal-left-side"></div>
            </div>
            <div class="w-full sm:w-8/12 mt-[0.75rem] sm:mt-0 sm:pl-[15px]">
                <div class="mt-[0.75rem] rounded-[12px] bg-[#F2F2F1] min-h-[310px] p-[1rem]" id="modal-right-side"></div>
                <div class="flex justify-end flex-wrap gap-[0.5rem] pt-[1rem]">
                    <button type="button" class="border border-gray-300 rounded h-[50px] px-[1rem] font-[600]" id="create-new-folder-btn">New Folder</button>
                    <button type="button" class="border border-gray-300 rounded h-[50px] px-[1rem] font-[600]" onclick="document.getElementById('folder-modal').style.display='none'">Close</button>
                    <button type="button" class="border border-gray-300 rounded h-[50px] px-[1rem] font-[600]" id="cancel-folder-btn" style="display:none;">Cancel</button>
                    <button type="button" class="bg-[#22C284] text-white rounded h-[50px] px-[1rem] font-[600]" id="move-btn">Move</button>
                    <button type="button" class="bg-[#22C284] text-white rounded h-[50px] px-[1rem] font-[600]" id="create-folder-btn" style="display:none;" disabled>Create Folder</button>
                </div>
            </div>
        </div>
    </div>
</div>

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

{{-- Assign to Class Modal --}}
<div id="assign-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" style="display:none;">
    <div class="bg-white rounded-lg w-full max-w-[800px] mx-[15px]">
        <div class="flex justify-center items-center p-[1rem] border-b">
            <h5 class="text-[18px] font-[700] text-center">Assign to a class</h5>
        </div>
        <div class="p-[1rem]">
            <div class="flex flex-wrap">
                <div class="w-full md:w-7/12 my-[0.5rem]">
                    <div class="border border-[#22C284] rounded p-[1rem] min-h-[200px]">
                        <ul id="my-classes-section" class="list-none p-0"></ul>
                    </div>
                    <div class="flex justify-end pt-[1rem] gap-[0.5rem]">
                        <button type="button" class="border border-gray-300 rounded px-[1rem] py-[0.5rem] font-[600]" onclick="document.getElementById('assign-modal').style.display='none'">Later</button>
                        <button type="button" class="bg-[#22C284] text-white rounded px-[1rem] py-[0.5rem] font-[600]" id="assign-btn" disabled>Assign</button>
                    </div>
                </div>
                <div class="w-full md:w-5/12 my-[0.5rem] md:pl-[15px]">
                    <div class="border border-[#22C284] rounded p-[1rem]">
                        <div class="mb-[1rem]">
                            <span class="block font-[600] mb-[0.5rem]">Start Date</span>
                            <input type="datetime-local" class="w-full border border-gray-300 rounded px-[8px] py-[6px]" id="start-date-time">
                        </div>
                        <div class="mb-[1rem]">
                            <span class="block font-[600] mb-[0.5rem]">Due Date</span>
                            <input type="datetime-local" class="w-full border border-gray-300 rounded px-[8px] py-[6px]" id="due-date-time">
                        </div>
                        <div class="mb-[0.5rem]">
                            <label class="flex items-center gap-[0.5rem] cursor-pointer">
                                <input type="checkbox" id="preventSkip" name="prevent_skipping_checkbox" value="1">
                                <span class="font-[500]">Prevent Skipping</span>
                            </label>
                        </div>
                        <div>
                            <label class="flex items-center gap-[0.5rem] cursor-pointer">
                                <input type="checkbox" id="trunoncc" name="turn_on_cc_checkbox" value="1">
                                <span class="font-[500]">Turn on CCs</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
var base_path = document.querySelector('meta[name="base-url"]').getAttribute('content');
var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// File upload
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
        .then(function(data) {
            if (data.status) {
                alert(data.message);
                location.reload();
            }
        });
    }
}

// Delete file
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('delete_file')) {
        if (confirm('Are you sure you want to delete this file?')) {
            var fileId = e.target.getAttribute('data-id');
            fetch("{{ url('delete-file') }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify({ file_id: fileId })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.status) { location.reload(); }
            });
        }
    }
});

// Edit file name modal
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('edit-file-name-modal')) {
        document.getElementById('edit-file-id').value = e.target.getAttribute('data-id');
        document.getElementById('edit-file-text').value = e.target.getAttribute('data-file-name');
        document.getElementById('file-link').value = e.target.getAttribute('data-file-link') || '';
        document.getElementById('edit-file-modal').style.display = 'flex';
    }
});

document.getElementById('edit-file-name-btn').addEventListener('click', function() {
    var fileId = document.getElementById('edit-file-id').value;
    var fileName = document.getElementById('edit-file-text').value;
    var link = document.getElementById('file-link').value;

    fetch("{{ url('edit-file') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
        body: JSON.stringify({ file_id: fileId, file_name: fileName, link: link })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.status) {
            document.getElementById('edit-file-modal').style.display = 'none';
            location.reload();
        }
    });
});

// Delete content & folders
var content_id_array = [];
var folder_id_array = [];
var file_id_array = [];

document.addEventListener('change', function(e) {
    if (e.target.name === 'action-checkbox') {
        var type = e.target.getAttribute('data-checkbox-type');
        var id = e.target.getAttribute('data-id');
        if (e.target.checked) {
            if (type === 'folder') folder_id_array.push(id);
            else if (type === 'video') content_id_array.push(e.target.getAttribute('data-content-id'));
            else if (type === 'files') file_id_array.push(id);
        } else {
            if (type === 'folder') folder_id_array = folder_id_array.filter(function(v){ return v !== id; });
            else if (type === 'video') { var cid = e.target.getAttribute('data-content-id'); content_id_array = content_id_array.filter(function(v){ return v !== cid; }); }
            else if (type === 'files') file_id_array = file_id_array.filter(function(v){ return v !== id; });
        }
    }
});
</script>
@endpush
