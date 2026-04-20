@extends('layouts.teacher')

@section('title', 'Visual Learning Kids | Live Assignment')

@section('teacher-content')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/plugins/adminlte/dist/css/adminlte.min.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
<style>
    .progresss {
        flex: 10;
        position: relative;
        display: flex;
        flex-basis: 100%;
        height: 15px;
        transition: height 0.3s;
        background: #F2F2F1;
        cursor: pointer;
        overflow: visible;
    }
    div.progressContainer {
        position: relative;
        padding-left: 25px;
    }
    div.progressContainer i {
        position: absolute;
        left: 0;
        top: 4px;
        display: none;
    }
    div.progressContainer i.active { display: inline-block; }
    #exit-modal { z-index: 9999; }
    span.courseStudent { border-radius: 25px; background-color: #dfdfdf; }
    span.courseStudentActive { background-color: #22c284; color: #fff; }

    /* Video player styles (matches old show-video) */
    .video_wrapper { position: relative; }
    .player { background: #000; }
    .player__video { width: 100%; }
    .player__controls { background: #F2F2F1; }
    .player__button { background: none; border: none; cursor: pointer; padding: 0; }
    .player__button img { width: 32px; height: 32px; }
    .progress { width: 100%; height: 15px; cursor: pointer; accent-color: #22c284; }
    .pseudoTimeUpdates { height: 10px; position: relative; }
    a.timedQuestion {
        position: absolute;
        display: block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #22c284;
        top: 0;
        transform: translateX(-50%);
        cursor: pointer;
    }
    .video_details h3 { font-size: 18px; font-weight: 700; }
    .video_details span { color: #666; font-size: 14px; display: block; margin-bottom: 8px; }
    .video_details h4 { font-size: 14px; font-weight: 700; margin-top: 8px; }
    .btn-custom {
        background-color: #22c284;
        color: #fff;
        border: none;
        border-radius: 4px;
        padding: 8px 16px;
        cursor: pointer;
        font-weight: 600;
    }
    .btn-custom:hover { background-color: #1aab71; color: #fff; }
    .green_btn { background-color: #22c284 !important; }
    .answer-check { margin-bottom: 10px; }
    .custom_fielset { border: 1px solid #ddd; border-radius: 4px; padding: 8px; margin-bottom: 0; }
    .custom_legend { font-size: 13px; width: auto; margin-bottom: 0; }
    .correct-icon { width: 18px; display: none; }
    .incorrect-icon { width: 18px; display: none; }
</style>
@endpush

{{-- Hidden inputs for JS --}}
<input type="hidden" id="current-page" value="present">
<input type="hidden" id="assignment-id" value="{{ request()->input('assignment_id') }}">
<input type="hidden" id="video-id" value="{{ $video_detail->items[0]->id ?? '' }}">
<input type="hidden" id="video_start_time" value="{{ isset($my_content->video_start_time) ? $my_content->video_start_time : '' }}">
<input type="hidden" id="video_end_time" value="{{ isset($my_content->video_end_time) ? $my_content->video_end_time : '' }}">
<input type="hidden" id="my-content-id" value="{{ isset($my_content->id) ? $my_content->id : '' }}">
<input type="hidden" id="question-id" value="">
<input type="hidden" id="video-watched-time" value="">
<input type="hidden" id="question-current-time" value="">
<div id="demo-div" style="display:none;"></div>

@php
    $content_id_var = isset($my_content->id) ? $my_content->id : 0;
@endphp

<section class="pb-5 pt-3 py-sm-5 mt-md-3 mt-lg-4">
    <div class="container">
        <div class="video_container_wrapper">
            <div class="row">
                <div class="col-md-8 py-2">
                    <div class="video_wrapper mt-2 mt-md-5">
                        <div class="player">
                            <div class="player__video viewer" id="video-placeholder"></div>
                            <div class="player__controls row align-items-center py-3 mx-0">
                                <div class="col-lg-1 col-md-2 col-sm-1 col-2 order-1 pr-1">
                                    <button class="player__button toggle btn" id="play">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-vid-Play.svg') }}">
                                    </button>
                                    <button class="player__button toggle btn" id="pause" style="display:none;">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Pause.svg') }}">
                                    </button>
                                </div>
                                <div class="col-lg-9 col-md-8 col-sm-8 col-7 order-2 pr-2 pl-sm-4 pl-md-0">
                                    <input type="range" id="progress-bar" value="0" min="0" max="" class="progress">
                                    <div class="pseudoTimeUpdates position-relative w-100" id="markers"></div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-3 col-3 order-3 pl-2 d-flex justify-content-end">
                                    <span id="current-time" class="mr-2"></span>
                                    <span id="duration"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="questions_list text-center mt-2 mt-md-5 pb-2 pl-2 pl-sm-3" id="added-question"></div>
                </div>

                <div class="col-md-4 pt-0 pb-3 py-md-2">
                    <div class="video_details mt-0 mt-md-5">
                        <h3>{{ \Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title, 30, ' ...') }}</h3>
                        <span>{{ $video_detail->items[0]->snippet->channelTitle }}</span>
                        <h4>Duration</h4>
                        <span id="video-duration"></span>
                    </div>

                    <div class="questions_block mt-2 form-group py-3">
                        <div id="confirmation-div"></div>
                        <div id="video-question-div" style="display:none;"></div>
                        <div class="answer_block pl-4" id="video-answer-div" style="display:none;"></div>
                        <div id="save-question-btn-div" style="display:block;" class="text-center text-md-left"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="row align-items-center mt-auto mb-3 border-top pt-3">
    <div class="col-12 col-lg-9 align-self-center text-center text-lg-left">
        <p class="mx-3">{{ \Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title, 300, ' ...') }}</p>
    </div>
    <div class="col-12 col-lg-3 align-self-center text-center text-lg-right">
        <button class="btn mx-3" data-toggle="modal" data-target="#exit-modal">Exit Live Mode</button>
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
                Check your students' progress by going to the assignment.<br></p>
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
<script src="{{ asset('assets/dist/js/live-assignment.js') }}?v=9.4"></script>
<script>
    var assignment_id = $('#assignment-id').val();
    var content_id    = $('#my-content-id').val();
    var question_number = '';
    var show_students = false;

    getAddedQuestions();

    function getAddedQuestions() {
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: base_path + 'get-added-questions/' + video_id,
            type: 'GET',
            data: { content_id: $('#my-content-id').val() },
            success: function(data) {
                $('#markers').empty();
                if (data.status == true) {
                    $('#added-question').empty();
                    $.each(data.questions, function(key, value) {
                        question_id_array.push(value['id']);
                        question_timing_array.push(value['question_timing']);
                        question_number = key + 1;
                        $('.timedQuestion').popover('hide');
                        var after_split = value['question_timing'].split(':');
                        var show_question_time = after_split[1] + ':' + after_split[2];
                        var after_divide_duration = value['video_duration'] / 95.5;
                        var seconds = (+after_split[0]) * 3600 + (+after_split[1]) * 60 + (+after_split[2]);
                        $('#markers').append('<a class="timedQuestion question_marker" data-id=' + value['id'] + ' data-question-number=' + question_number + ' data-container="body" data-toggle="popover" data-placement="bottom" data-content=' + show_question_time + ' style="left: ' + (seconds / after_divide_duration) + '%"> </a>');
                        $('.timedQuestion').popover('show');
                    });
                }
            },
            error: function() { getAddedQuestions(); }
        });
    }

    function renderQuestionAnswer(question_id, question_number, btn_press_type) {
        show_students = false;
        $('#confirmation-div').empty();
        return $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'GET',
            url: '{{ url("get-live-added-question") }}/' + question_id + '?class_id=' + class_obj.class_id + '&assignmentt_id=' + assignmentt_id + '&status=' + status,
            success: function(data) {
                if (data.status == true) {
                    $('#question-id').val(question_id);
                    $('#video-question-div').empty();
                    $('#video-answer-div').empty();
                    $('#save-question-btn-div').empty();

                    var decoded = $('<div />').html(data.question.question).text();
                    var parsed_html = $.parseHTML(decoded);

                    $('#video-question-div').append('<label>Question # <span>' + question_number + '</span></label><div class="form-control mb-2" rows="3" readonly id="question-section" style="min-height:80px"></div>');
                    $('#question-section').append(parsed_html);

                    if (btn_press_type == null) { right_answer_array = []; }

                    var continue_btn_view;
                    if (right_answer_array.length <= 0 && data.question.question_type == 'open_end') {
                        show_students = true;
                        continue_btn_view = '<div class="col-6"><button class="btn-custom add_continue py-2 mt-4 btn-block" id="rewatch-btn">Rewatch</button></div><div class="col-6"><button type="button" class="btn-custom add_continue py-2 mt-4 btn-block" id="continue-btn">Continue</button></div>';
                    } else if (right_answer_array.length <= 0 && data.question.question_type != 'open_end') {
                        show_students = true;
                        continue_btn_view = '<div class="col-6"><button class="btn-custom add_continue py-2 mt-4 btn-block" id="rewatch-btn">Rewatch</button></div><div class="col-6"><button type="button" class="btn-custom add_continue py-2 mt-4 btn-block" id="submit-answer-btnn" data-question-number=' + question_number + '>Submit</button></div>';
                    } else {
                        continue_btn_view = '<div class="col-6"><button class="btn-custom add_continue py-2 mt-4 btn-block" id="rewatch-btn">Rewatch</button></div><div class="col-6"><button type="button" class="btn-custom add_continue py-2 mt-4 btn-block" id="continue-btn">Continue</button></div>';
                    }

                    if (data.question.question_type == 'multiple_choice') {
                        $.each(data.question.answer, function(key, value) {
                            var radio_button_status = '', correct_icon_class = 'd-none', incorrect_icon_class = 'd-none', radio_button_disabled = '';
                            var answer_number = key + 1;
                            if (btn_press_type != null && btn_press_type == 'submit') {
                                radio_button_disabled = 'disabled';
                                if ($.inArray(value.id.toString(), right_answer_array) >= 0) {
                                    radio_button_status = 'checked';
                                }
                                var correct_answer_ids = JSON.parse(data.question.correct_answer_id);
                                if ($.isArray(correct_answer_ids)) {
                                    if ($.inArray(value.id, correct_answer_ids) >= 0) { correct_icon_class = ''; }
                                    else { incorrect_icon_class = ''; }
                                } else {
                                    if (value.id == data.question.correct_answer_id) { correct_icon_class = ''; }
                                    else { incorrect_icon_class = ''; }
                                }
                            }
                            var decoded_ans = $('<div />').html(value.answer).text();
                            var parsed_ans = $.parseHTML(decoded_ans);
                            $('#video-answer-div').append('<input type="hidden" name="answers_id_array[]" value=' + value.id + '><div class="answer-check answer-check-radio pl-0 custom-control custom-radio"><fieldset class="custom_fielset"><legend class="custom_legend"><input class="custom-control-input" type="checkbox" name="answerRadioss" ' + radio_button_status + ' ' + radio_button_disabled + ' id="answerRadios' + answer_number + '" value="' + answer_number + '" data-answer-id=' + value.id + '><label class="custom-control-label" for="answerRadios' + answer_number + '">Answer ' + answer_number + '</label></legend><legend class="custom_legend custom_legend_right"><img loading="lazy" src="{{ asset("assets/dist/img/Union-3.svg") }}" class="incorrect ' + incorrect_icon_class + ' incorrect-icon" id="incorrect-answer-answerRadios' + answer_number + '"><img loading="lazy" src="{{ asset("assets/dist/img/Checkbox.svg") }}" class="correct ' + correct_icon_class + ' correct-icon" id="correct-answer-answerRadios' + answer_number + '"></legend><div class="custom_textarea" rows="1" id="ckeditor-answer' + answer_number + '" readonly></div></fieldset></div>');
                            $('#ckeditor-answer' + answer_number).append(parsed_ans);
                        });
                    }

                    $('#save-question-btn-div').append('<div id="radio-button-error" class="row">' + continue_btn_view + '<div class="col-12 mt-3 student_answered text-left"></div>');
                    $('#video-question-div').show();
                    $('#video-answer-div').show();
                    $('#save-question-btn-div').show();
                }
            },
            error: function() { renderQuestionAnswer(question_id, question_number, btn_press_type); }
        });
    }

    var right_answer_array = [];
    $(document).on('click', 'input[name="answerRadioss"]', function() {
        var right_answer_id = $(this).attr('id');
        if ($(this).prop('checked') == true) {
            right_answer_array.push($(this).attr('data-answer-id'));
            $('#correct-answer-' + right_answer_id).removeClass('d-none');
            $('#incorrect-answer-' + right_answer_id).addClass('d-none');
        } else {
            right_answer_array.splice($.inArray($(this).attr('data-answer-id'), right_answer_array), 1);
            $('#incorrect-answer-' + right_answer_id).removeClass('d-none');
            $('#correct-answer-' + right_answer_id).addClass('d-none');
        }
    });

    $(document).on('click', '#submit-answer-btnn', function() {
        $('#add-question-div').fadeOut().delay(1000).fadeIn();
        status = 'debate';
        updateAssignmentStatusFunction(status);
        $('#added-question').html('<img loading="lazy" src="{{ url("/assets/dist/img/loader_2.gif") }}" style="width:13%;height:13%;margin-top:10%;">');
        renderQuestionAnswer($('#question-id').val(), $(this).attr('data-question-number'), 'submit');
    });

    $(document).on('click', '#continue-btn', function() {
        $('#added-question').html('');
        $('#video-question-div').fadeOut().delay(10000);
        $('#video-answer-div').fadeOut().delay(10000);
        $('#save-question-btn-div').fadeOut().delay(10000);
        right_answer_array = [];
        player.seekTo(parseInt(current_question_time) + 0.5);
        player.playVideo();
        status = 'playing';
        show_students = false;
        updateAssignmentStatusFunction(status);
    });

    $(document).on('click', '#rewatch-btn', function() {
        show_students = false;
        $('#added-question').html('');
        count = 0;
        pre_count = 0;
        player.seekTo(parseInt(rewatch_time) + 0.5);
        $('#video-question-div').fadeOut().delay(10000);
        $('#video-answer-div').fadeOut().delay(10000);
        $('#save-question-btn-div').fadeOut().delay(10000);
        player.playVideo();
        status = 'playing';
        updateAssignmentStatusFunction(status);
    });

    @php
        $assignment_id_php = $assignment_id;
        $class_php = $class;
    @endphp
    var class_info = '{!! json_encode($class_php) !!}';
    var class_obj  = JSON.parse(class_info);
    var assignmentt_id = '{{ $assignment_id_php }}';
    var ajax_fire = 'no';
    var function_var, function_varr;

    function setClassIsLive() {
        setClassIsLiveFunction();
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

    function setClassIsLiveFunction() {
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
                assignment_id: assignmentt_id,
                assignment_live: 'yes'
            },
            success: function(data) {
                if (data.status == false) { alert('Something went wrong'); return; }

                students = [];
                students_info = [];
                $.each(data.live_students, function(key, val) {
                    var diff_time = (new Date()).getTime() - val.student_is_live;
                    if (diff_time <= 10000) {
                        students.push(val.student.id);
                        students_info.push(val.student);
                    }
                });

                var total_students = students.length;
                var total_students_answered = 0;
                $.each(data.student_assignment, function(k, v) {
                    if ($.inArray(parseInt(v.student_id), students) >= 0) { total_students_answered++; }
                });

                if (total_students > 0) {
                    $('.student_answered').html(total_students_answered + ' out of ' + total_students + ' answered');
                } else {
                    $('.student_answered').html('0 out of 0 answered');
                }

                if (status == 'debate' && data.assignment_questions != null) {
                    var x = '<body><div class="container-fluid"><div class="row"><div class="col-12 col-lg-6 mt-5 text-left">';
                    var total_students_attempt = 0;
                    $.each(data.student_assignment, function(k, v) {
                        if ($.inArray(parseInt(v.student_id), students) >= 0) { total_students_attempt++; }
                    });

                    if (data.assignment_questions.answer) {
                        x += '<h3 class="mb-4">Debate</h3>';
                        $.each(data.assignment_questions.answer, function(key, answer) {
                            var answer_attempt = 0;
                            var correct_ids = JSON.parse(data.assignment_questions.correct_answer_id);
                            var classs, color;
                            if ($.isArray(correct_ids)) {
                                if ($.inArray(answer.id, correct_ids) >= 0) { classs = 'fa-arrow-right'; color = 'bg-success'; }
                                else { classs = ''; color = 'bg-danger'; }
                            } else {
                                if (data.assignment_questions.correct_answer_id == answer.id) { classs = 'fa-arrow-right'; color = 'bg-success'; }
                                else { classs = ''; color = 'bg-danger'; }
                            }
                            x += '<div class="progressContainer"><i class="active fa-solid ' + classs + '"></i>';
                            if (data.assignment_questions.question_type == 'multiple_choice') {
                                var decoded = $('<div />').html(answer.answer).text();
                                x += decoded;
                            }
                            if (data.student_assignment.length > 0) {
                                $.each(data.student_assignment, function(kk, vv) {
                                    if ($.inArray(parseInt(vv.student_id), students) >= 0) {
                                        if ($.isArray(JSON.parse(vv.answer_id))) {
                                            if ($.inArray(String(answer.id), JSON.parse(vv.answer_id)) >= 0) { answer_attempt++; }
                                        } else {
                                            if (vv.answer_id == answer.id) { answer_attempt++; }
                                        }
                                    }
                                });
                            }
                            var percentage = (total_students_attempt > 0 && answer_attempt > 0) ? parseInt(answer_attempt / total_students_attempt * 100) : 0;
                            x += '<div class="progresss my-3"><div class="progress-bar ' + color + '" role="progressbar" style="width: ' + percentage + '%;" aria-valuenow="' + percentage + '" aria-valuemin="0" aria-valuemax="100">' + percentage + '%</div></div></div>';
                        });
                    }
                    x += '</div></div></div></body>';
                    $('#added-question').html(x);
                } else if (status == 'stop' && show_students === true) {
                    var html = '<h3 class="mb-3 text-left">Student\'s Answers :</h3>';
                    if (students_info.length > 0) {
                        html += '<div class="col-12 col-lg-6 mt-4">';
                        $.each(students_info, function(index, stud) {
                            html += '<span class="courseStudent btn border disabled py-2 px-3 m-2 student_div" id="student-' + stud.id + '" data-id="' + stud.id + '">' + stud.first_name + ' ' + stud.last_name + '</span>';
                        });
                        html += '</div>';
                        $('#added-question').html(html);
                        $.each(data.student_assignment, function(idx, vvvv) {
                            if ($.inArray(parseInt(vvvv.student_id), students) >= 0) {
                                $('#student-' + vvvv.student_id).addClass('courseStudentActive');
                            } else {
                                $('#student-' + vvvv.student_id).removeClass('courseStudentActive');
                            }
                        });
                    } else {
                        $('#added-question').html('');
                    }
                } else {
                    $('#added-question').html('');
                }
            },
            error: function() { setClassIsLiveFunction(); }
        });
    }

    function checkAjaxFireFunction() {
        if (ajax_fire == 'yes') { ajax_fire = 'no'; }
        else { setClassIsLiveFunction(); }
    }

    function updateAssignmentStatusFunction(status) {
        return $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            url: '{{ url("update-assignment-status") }}',
            data: { class_id: class_obj.class_id, status: status, assignment_id: assignmentt_id },
            success: function(data) { if (data.status == false) { alert('Something went wrong'); } },
            error: function() { updateAssignmentStatusFunction(status); }
        });
    }

    function exitLiveMode() {
        return $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            url: '{{ url("exit-live-mode") }}',
            data: { class_id: class_obj.class_id, assignment_id: assignmentt_id },
            success: function(data) {
                if (data.status == true) { window.location.replace('{{ url("teacher/my-classes") }}'); }
                else { alert('Something went wrong'); }
            },
            error: function() { exitLiveMode(); }
        });
    }

    $(document).ready(function() {
        setClassIsLive();
        checkAjaxFire();
        updateAssignmentStatusFunction('none');
    });

    $('#exit-live-mode').on('click', function() {
        stopFunction();
        exitLiveMode();
    });
</script>
@endpush

@endsection
