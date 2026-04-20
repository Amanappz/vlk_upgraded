<div class="quick-nav table-responsive" style="max-height: 650px;">
    <table>
        <thead style="background-color: #fff;position: sticky;top: 0;z-index:999;">
            <tr class="headding_Wrap">
                <th class="sticky-th" rowspan="2">
                    <button class="export_btn">Export Gradebook</button>
                </th>
                <th class="skew">
                    <div class="odd headingWrapper">
                        <span>
                            <div>
                                <span>Total score</span>
                            </div>
                            <div>
                                <span>out of 100</span>
                            </div>
                        </span>
                    </div>
                    <div class=" odd gradeBookVideoWrp"></div>
                </th>

@php
$assignment_arrays = [];
$assignment_scores_array = [];
$student_videos_avg_score_counter = 0;
$student_videos_avg_score = 0;
@endphp
@foreach($class_assignments as $key => $assignment )

                <th class="skew">
                    @php
                    $number = $key+1;
                    if($number%2==0 )
                    {
                        $class = 'odd';
                    }
                    else
                    {
                        $class = '';
                    }
                    @endphp
                    <div class="{{$class}} headingWrapper">
                        <span>
                            <div>
                            @php
                            $assignment_arrays[] = array($assignment['id'],$assignment['content_id'],$assignment['teacher_id']);

                            @endphp
                                @if(isset($video_info[$key]->snippet->title))
                                <span data-toggle="tooltip" data-placement="top" title="{{$video_info[$key]->snippet->title}}">{{$video_info[$key]->snippet->title}}</span>
                                @else
                                <span>N/A</span>
                                @endif
                            </div>
                            <div>
                                @if($assignment['due_date'] != null)
                                <span>{{date('M,d',strtotime($assignment['due_date']))}}th</span>
                                @else
                                <span>No due date</span>
                                @endif
                            </div>
                        </span>
                    </div>
                    <div class="{{$class}} gradeBookVideoWrp">
                        <div class="gradeBookContent">
                            @if(isset($video_info[$key]->snippet->thumbnails->medium->url))
                            <img loading="lazy" src="{{$video_info[$key]->snippet->thumbnails->medium->url}}" alt="" class="img-fluid">
                            @else
                            N/A
                            @endif
                        </div>
                    </div>
                </th>
@endforeach
            </tr>

        </thead>
        <tbody>
        @foreach($class_students as $key1 => $student)
        @if($student['id'] != 'temp')
        @php
        $total_score = 0;
        $total_assignment_grade = 0;
        $counter = 0;

        @endphp
        <tr>
            <td class="project-name sticky-td">{{$student['student']['last_name']}}, {{$student['student']['first_name']}}</td>
        @php

        foreach($assignment_arrays as $assignment_array)
        {
            $total_score_calculation = calculateAssignmentGrade($student['student_id'],$assignment_array[0],$assignment_array[1],$assignment_array[2]);

            if($total_score_calculation['total_grade'] > 0)
            {
                $counter++;
                $total_assignment_grade += $total_score_calculation['total_grade'];
            }
        }
        if($total_assignment_grade > 0)
        {
            $total_score = $total_assignment_grade / $counter;
            $student_videos_avg_score += $total_score;
            $student_videos_avg_score_counter++;
        }

        if((int)$total_score >= 70 && (int)$total_score <= 100)
        {
            $color = 'gradeBook_success';
        }
        else if((int)$total_score >= 60 && (int)$total_score <= 69)
        {
            $color = 'gradeBook_warn';
        }
        else if((int)$total_score <= 59)
        {
            $color = 'gradeBook_danger';
        }
        @endphp
                <td class="odd">
                    <div class="gradeBookContent">
                        <div class="{{$color}}">
                            <span>{{(int)$total_score}}</span>
                        </div>
                    </div>
                </td>
        @foreach($assignment_arrays as $key3 => $assignment_array)
        @php
        $assignment_calculation = calculateAssignmentGrade($student['student_id'],$assignment_array[0],$assignment_array[1],$assignment_array[2]);
        $assignment_scores_array[$assignment_array[0]][] = $assignment_calculation['total_grade'];
        $number = $key3+1;
        if($number%2==0 )
        {
            $class = 'odd';
        }
        else
        {
            $class = '';
        }
        @endphp


                @if($assignment_calculation['total_grade'] > 0)
                @php
                if($assignment_calculation['total_grade'] >= 70 && $assignment_calculation['total_grade'] <= 100)
                {
                    $color = 'gradeBook_success';
                }
                else if($assignment_calculation['total_grade'] >= 60 && $assignment_calculation['total_grade'] <= 69)
                {
                    $color = 'gradeBook_warn';
                }
                else if($assignment_calculation['total_grade'] <= 59)
                {
                    $color = 'gradeBook_danger';
                }
                @endphp
                <td class="{{$class}}">
                    <div class="gradeBookContent">
                        <div class="{{$color}} assignment_score" data-id="{{$assignment_array[0]}}" data-student-id="{{$student['student_id']}}">
                            <span>{{$assignment_calculation['total_grade']}}</span>
                        </div>
                    </div>
                </td>
                @else
                    @if($assignment_calculation['total_answered_questions'] > 0)
                    <td class="{{$class}}">
                    <div class="gradeBookContent">
                        <div class="gradeBook_danger assignment_score" data-id="{{$assignment_array[0]}}" data-student-id="{{$student['student_id']}}"><span>{{$assignment_calculation['total_grade']}}</span></div>
                    </div>
                    </td>
                    @else
                    <td class="{{$class}}">
                    <div class="gradeBookContent">
                        <div class="gradeBook_grey"></div>
                    </div>
                    </td>
                    @endif
                @endif
                </td>
        @endforeach
            </tr>
        @else
        <tr>
            @php
            $total_class_avg = 0 ;

            if($student_videos_avg_score > 0 && $student_videos_avg_score_counter > 0 )
            {
                $total_class_avg = $student_videos_avg_score / $student_videos_avg_score_counter;

                if((int)$total_class_avg >= 70 && (int)$total_class_avg <= 100)
                {
                    $color = 'gradeBook_success';
                }
                else if((int)$total_class_avg >= 60 && (int)$total_class_avg <= 69)
                {
                    $color = 'gradeBook_warn';
                }
                else if((int)$total_class_avg <= 59)
                {
                    $color = 'gradeBook_danger';
                }

            }
            @endphp
            <td class="project-name sticky-td"></td>
            <td class="odd">
                <div class="gradeBookContent">
                    <div class="{{$color}}">
                        <span>{{(int)$total_class_avg}}</span>
                    </div>
                </div>
            </td>
            @foreach($assignment_arrays as $key3 => $assignment_array)
            @php
            $total_video_score = 0;
            $counter_video = 0;
            $avg_video_score = 0;
            foreach($assignment_scores_array as $key4 => $assignment_scores)
            {
                if($key4 == $assignment_array[0])
                {
                    foreach($assignment_scores as $assignment_score)
                    {
                        if($assignment_score > 0)
                        {
                            $counter_video++;
                        }
                        $total_video_score += $assignment_score;
                    }
                }
                if($counter_video > 0 &&  $total_video_score > 0)
                {
                    $avg_video_score = $total_video_score / $counter_video;
                }

            }
            @endphp
            <td class="odd">
                <div class="gradeBookContent">
                    @if((int)$avg_video_score > 0)
                    @php
                    if((int)$avg_video_score >= 70 && (int)$avg_video_score <= 100)
                    {
                        $color = 'gradeBook_success';
                    }
                    else if((int)$avg_video_score >= 60 && (int)$avg_video_score <= 69)
                    {
                        $color = 'gradeBook_warn';
                    }
                    else if((int)$avg_video_score <= 59)
                    {
                        $color = 'gradeBook_danger';
                    }
                    @endphp
                    <div class="{{$color}}"><span>{{(int)$avg_video_score}}</span></div>
                    @else
                    <div class="gradeBook_grey"></div>
                    @endif
                </div>
            </td>
            @endforeach
        </tr>
        @endif
        @endforeach
        </tbody>
    </table>
</div>