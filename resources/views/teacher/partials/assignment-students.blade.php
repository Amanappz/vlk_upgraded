<table class="table assignment_students_table">
    <thead>
        <tr>
            <th scope="col">Student Name</th>
            <th scope="col">Grade so far</th>
            <th scope="col">% of Attempted questions so far</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students_array as $key => $student)
        @php
        if($student['assignment_part'])
        {
            $video_watched =  $student['assignment_part'] * 10;
        }
        else
        {
            $video_watched =  0;
        }
        @endphp

        @php
        $total_grade = calculateStudentAssignmentGrade($student['students'][0]['id'], $student['assigned_id'],$content_id);
        $attempt_questions_percentage = 0;
        if($total_grade)
        {
            $grade = $total_grade['total_grade'].'/100';
        }
        else
        {
            $grade = '';
        }

        if($total_grade['total_question'] && $total_grade['total_answered_questions'])
        {
            $attempt_questions_percentage = ( (int)$total_grade['total_answered_questions'] /  (int)$total_grade['total_question'] ) * 100 ;
        }
        @endphp

        <tr class="table_row" data-href="{{ url('student-assignment-progress') }}/{{$student['students'][0]['id']}}/{{$student['assigned_id']}}/{{$content_id}}">
            <td>{{$student['students'][0]['first_name']}} {{$student['students'][0]['last_name']}}</td>
            <td>{{$grade}}</td>
            <td>{{(int)$attempt_questions_percentage}}%</td>
        </tr>
        @endforeach
    </tbody>
</table>