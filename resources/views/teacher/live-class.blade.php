@extends('layouts.teacher')

@section('title', 'Visual Learning Kids | Live Mode')

@section('teacher-content')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/plugins/adminlte/dist/css/adminlte.min.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
<style>
    html, body { height: 100%; width: 100%; }
    div.container-fluid { height: 100vh; display: flex; flex-flow: column; }
    p#classCode { font-size: 17px; }
    p#classCode span { font-weight: 700; color: #22c284; }
    #classStartBtn { background-color: #22c284; color: #fff; border: 0; }
    p#joiningCount { font-size: 17px; }
    span.courseStudent { border-radius: 25px; background-color: #dfdfdf; }
    span.courseStudentActive { background-color: #22c284; color: #fff; }
    h1 { font-weight: 700; color: #22c284; }
</style>
@endpush

<div class="container-fluid">
    <div class="row mt-3">
        <div class="col-12 text-right">
            <p id="classCode" class="mr-lg-3">Class code: <span>{{ $class_info->class_code }}</span></p>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-6 mt-5 text-center">
            <p>Students: To start LIVE MODE, first LOGIN to your VLK account, then under MY CLASSES, click on your teacher's class.</p>
            <h1 class="mb-5 text-center">{{ $class_info->name }}</h1>
            <p id="joiningCount"><span id="joined-students"><b>0</b></span> out of <span id="total-students"><b>{{ count($class_students) }}</b></span> students have joined the class and are ready to start</p>
            <p>We are waiting for everyone to join to start LIVE MODE</p>
            <div class="students_div">
                @foreach($class_students as $class_student)
                    <span class="courseStudent btn border disabled py-2 px-3 m-2 student_div"
                          id="student-{{ $class_student->student->id }}"
                          data-id="{{ $class_student->student->id }}">
                        {{ $class_student->student->first_name }} {{ $class_student->student->last_name }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
    <div class="row align-items-center mt-auto mb-3 border-top pt-3">
        <div class="col-12 col-lg-8 align-self-center text-center text-lg-left">
            <p class="">{{ \Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title, 300, ' ...') }}</p>
        </div>
        <div class="col-12 col-lg-4 align-self-center text-center text-lg-right">
            <button class="btn mx-3" data-toggle="modal" data-target="#exit-modal">Exit Live Mode</button>
            <button id="classStartBtn" class="btn btn-primary mx-3 start-live-mode">Start!</button>
        </div>
    </div>
</div>

{{-- Exit Live Mode Modal --}}
<div class="modal fade" id="exit-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog mt-5" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="col-10">
                    <h5 class="modal-title"><b class="text-center">You are exiting Live Mode</b></h5>
                </div>
                <div class="col-2">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <p class="mb-3 text-center">Exiting Live Mode will redirect your students back to "MY CLASSES".
                Check your students' progress by going to the assignment.</p>
            </div>
            <div class="modal-footer pb-4 border-0">
                <div class="col-12 text-center">
                    <button type="button" class="btn mb-2 mb-sm-0 px-5 mt-0 ml-2" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success text-white px-5 ml-2" id="exit-live-mode">Exit Live Mode</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('assets/plugins/adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/plugins/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
    var Toast = typeof Swal !== 'undefined' ? Swal.mixin({
        toast: true, position: 'top', showConfirmButton: false, timer: 3000, timerProgressBar: true
    }) : null;

    @php
        $assignment_id_php = $assignment_id;
        $class_info_php    = $class;
        $video_id_php      = $video_detail->items[0]->id ?? '';
        $content_id_php    = $content_id_param ?? '';
    @endphp

    var class_info    = '{!! json_encode($class_info_php) !!}';
    var assignment_id = '{{ $assignment_id_php }}';
    var video_id      = '{{ $video_id_php }}';
    var content_id    = '{{ $content_id_php }}';
    var class_obj     = JSON.parse(class_info);
    var ajax_fire     = 'no';
    var function_var, function_varr;

    function setClassIsLive() {
        setClassIsLiveFunction('live');
        function_var = setTimeout(setClassIsLive, 4000);
    }

    function checkAjaxFire() {
        checkAjaxFireFunction();
        function_varr = setTimeout(checkAjaxFire, 6000);
    }

    function stopFunction() {
        clearTimeout(function_var);
        clearTimeout(function_varr);
    }

    function setClassIsLiveFunction(status) {
        ajax_fire = 'yes';
        var time = (new Date()).getTime();
        return $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            url: '{{ url("set-class-is-live") }}',
            data: {
                class_id: class_obj.class_id,
                current_time: time,
                status: status,
                assignment_id: assignment_id,
                assignment_live: 'no'
            },
            success: function(data) {
                if (data.status == true && data.live_students.length > 0) {
                    var live_students = 0;
                    $.each(data.live_students, function(key, val) {
                        var diff_time = (new Date()).getTime() - val.student_is_live;
                        if (diff_time <= 10000) {
                            var html = '<span class="courseStudent btn border disabled py-2 px-3 m-2 student_div" id="student-' + val.student.id + '" data-id="' + val.student.id + '">' + val.student.first_name + ' ' + val.student.last_name + '</span>';
                            if ($('#student-' + val.student.id).length <= 0) {
                                $('.students_div').append(html);
                            }
                            $('#student-' + val.student.id).addClass('courseStudentActive');
                            live_students++;
                        } else {
                            $('#student-' + val.student.id).removeClass('courseStudentActive');
                        }
                    });
                    $('#joined-students').html('<b>' + live_students + '</b>');
                }
            },
            error: function() { setClassIsLiveFunction(status); }
        });
    }

    function checkAjaxFireFunction() {
        if (ajax_fire == 'yes') { ajax_fire = 'no'; }
        else { setClassIsLiveFunction('live'); }
    }

    function exitLiveMode() {
        return $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            url: '{{ url("exit-live-mode") }}',
            data: { class_id: class_obj.class_id, assignment_id: assignment_id },
            success: function(data) {
                if (data.status == true) {
                    window.location.replace('{{ url("teacher/my-classes") }}');
                } else {
                    alert('Something went wrong');
                }
            },
            error: function() { exitLiveMode(); }
        });
    }

    $(document).ready(function() {
        setClassIsLive();
        checkAjaxFire();
    });

    $('#exit-live-mode').on('click', function() {
        stopFunction();
        exitLiveMode();
    });

    $('.start-live-mode').on('click', function() {
        window.location.replace('{{ url("video") }}/' + video_id + '/live-assignment/' + content_id + '?assignment_id=' + assignment_id);
    });
</script>
@endpush

@endsection
