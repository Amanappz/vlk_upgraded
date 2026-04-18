@extends('layouts.teacher')
@section('teacher-content')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/dist/css/admin/adminlte.min.css') }}">
@endpush

<div class="main_wrapper">
        <section class="py-5 mt-0 mt-md-3">
            <div class="container">
                <div class="row mt-3 pb-1 align-items-center">
                    <div class="col-md-4 col-sm-12 col-12">
                        <h4 class="pr-4 font-weight-bold mb-3">{{$assignment_student['student']['last_name']}} {{$assignment_student['student']['first_name']}}</h4>
                    </div>
                    <div class="col-md-8 col-sm-12 mt-2 mt-sm-0 d-flex justify-content-sm-start justify-content-md-start justify-content-lg-end">
                        <div class="row grade_outcome">
                            <div class="col-md mb-3">
                                <div class="d-flex flex-column">
                                    <h6 class="head_text">Grade</h6>
                                    @php
                                    $total_grade = calculateStudentAssignmentGrade($assignment_student['student']['id'], $assignment_student['assigned_id'],$content_id);
                                    if($total_grade)
                                    {
                                    $grade = $total_grade;
                                    }
                                    else
                                    {
                                    $grade = $total_grade;
                                    }
                                    @endphp
                                    <div class="sub_head_text"><span>{{$grade['total_grade']}}</span><span>/100</span></div>
                                </div>
                            </div>
                            <div class="col-md mb-3">
                                <div class="d-flex flex-column">
                                    <h6 class="head_text">Video Watched</h6>
                                    @php
                                    if($assignment_student['assignment_part'])
                                    {
                                    $video_watched =  $assignment_student['assignment_part'] * 10;
                                    }
                                    else
                                    {
                                    $video_watched =  0;
                                    }
                                    @endphp
                                    <div class="sub_head_text"><span>{{$video_watched}}</span><span>%</span></div>
                                </div>
                            </div>
                            <div class="col-md mb-3">
                                <div class="d-flex flex-column">
                                    <h6 class="head_text">Correct Responses</h6>
                                    <div class="sub_head_text"><span>{{$grade['correct_answers']}}</span><span>/{{$grade['total_question']}} Questions ({{$grade['total_answered_questions']}} answered)</span></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="video_container_wrapper">
                    <div class="row">
                        <div class="col-12">
                            <div class="qa_question_block questions_block mt-2 form-group py-3">

                                <div class="answer_block pl-2">
                                    @if($assignment_questions)
                                    @foreach($assignment_questions as $key => $assignment_question)
                                    @if($assignment_question['answered_question']!= null && $assignment_question['id'] == $assignment_question['answered_question']['question_id'])
                                    <div class="qa_answer_section">
                                        <div class="qa_asked_q">
                                            {!! html_entity_decode($assignment_question['question']) !!}
                                        </div>
                                        <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
                                            <fieldset class="custom_fielset">
                                                <legend class="custom_legend">
                                                    <label class="custom-control-label no_display" for="answerRadios1">
                                                        {{$assignment_student['student']['last_name']}}, {{$assignment_student['student']['first_name']}}
                                                    </label>
                                                </legend>
                                                <div class="no-answer-yet">
                                                <form>
                                                @if($assignment_question['answer'])
                                                @foreach($assignment_question['answer'] as $answer)
                                                    @php
                                                     if(is_array(json_decode($assignment_question['answered_question']['answer_id'])))
                                                    {
                                                        if(in_array($answer['id'], json_decode($assignment_question['answered_question']['answer_id'])))
                                                        {
                                                            $checked = 'checked';
                                                        }
                                                        else
                                                        {
                                                            $checked = '';
                                                        }
                                                    }
                                                    else
                                                    {
                                                        if($assignment_question['answered_question']['answer_id'] == $answer['id'])
                                                        {
                                                            $checked = 'checked';
                                                        }
                                                        else
                                                        {
                                                            $checked = '';
                                                        }
                                                    }

                                                    @endphp
                                                    <div class="form-group">
                                                      <input type="checkbox" id="{{$answer['id']}}" disabled {{$checked}}>
                                                        <label for="{{$answer['id']}}">@if($assignment_question['question_type'] == 'multiple_choice')
                                                        {!! html_entity_decode($answer['answer']) !!}
                                                        @else
                                                        {!! html_entity_decode($assignment_question['answered_question']['open_end_answer']) !!}
                                                        @endif
                                                     </label>
                                                    </div>
                                                 @endforeach
                                                 @endif
                                                  </form>
                                                  </div>
                                            </fieldset>
                                        </div>
                                    </div>
                                    @else
                                    <div class="qa_answer_section">
                                        <div class="qa_asked_q">
                                            {!! html_entity_decode($assignment_question['question']) !!}
                                        </div>
                                        <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
                                            <fieldset class="custom_fielset">
                                                <legend class="custom_legend">
                                                    <label class="custom-control-label no_display" for="answerRadios1">
                                                        {{$assignment_student['student']['last_name']}}, {{$assignment_student['student']['first_name']}}
                                                    </label>
                                                </legend>
                                                <div class="no-answer-yet">
                                                    Not answered yet
                                                </div>
                                            </fieldset>
                                        </div>
                                    </div>

                                    @endif
                                    @endforeach
                                    @else
                                    <span>Questions not added for this assignment.</span>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
</div>

@endsection