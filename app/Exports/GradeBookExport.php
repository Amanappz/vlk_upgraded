<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Auth;
use App\Models\AssignToClass;
use App\Models\StudentClass;
use App\Models\MyContent;
use Illuminate\Support\Facades\Http;

class GradeBookExport implements FromCollection, WithMapping, WithHeadings
{
	use Exportable;
    public $student_videos_avg_score_counter = 0;
    public $student_videos_avg_score = 0;
    public $assignment_scores_array = [];
	function __construct($class_id,$start_date,$due_date,$school_year)
    {
        $this->class_id = $class_id;
        $this->start_date = $start_date;
        $this->due_date = $due_date;
        $this->school_year = $school_year;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
		$class_students = StudentClass::where(['class_id'=>$this->class_id])->with('student')->get();
        $temp = array("id" => "temp");
        $class_students_array = $class_students->toArray();
        array_push($class_students_array, $temp);
        return collect($class_students_array);
    }

    public function map($student): array
    {
        $total_score = 0;
        $total_assignment_grade = 0;
        $counter = 0;
    	$class_assignments = AssignToClass::where(['class_id'=>$this->class_id,'teacher_id'=>Auth::User()->id]);

        $start_date = '';
        $due_date = '';
        if(!empty($this->start_date) && $this->start_date != null)
        {
          $start_date = date('Y-m-d',strtotime($this->start_date));

        }

        if(!empty($this->due_date) && $this->due_date != null)
        {
          $due_date =  date('Y-m-d',strtotime($this->due_date));
          $due_date = $due_date.' 23:59:00';
        }

        if(!empty($start_date) && !empty($due_date)){
        $class_assignments->where('start_date','>=',$start_date)
        ->where('due_date','<=',$due_date);
        }elseif(empty($start_date) && !empty($due_date)){
        $class_assignments->where('due_date','<=',$due_date);
        }elseif(!empty($start_date) && empty($due_date)){
        $class_assignments->where('start_date','>=',$start_date);
        }

        if(!empty($this->school_year) && $this->school_year != 'null')
        {
          $future_year = $this->school_year + 1;
          $start_date_year = $this->school_year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
          $end_date_year = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');
          $class_assignments->where('start_date','>=',$start_date_year)
          ->where('due_date','<=',$end_date_year);
        }

        $class_assignments = $class_assignments->get()->toArray();

        $data = [];
        // dd($student['id']);
        if($student['id'] != 'temp')
        { 
            $data[] = $student['student']['first_name'];
            $data[] = $student['student']['last_name'];
            foreach($class_assignments as $key => $assignment )
            {
                $assignment_calculation = calculateAssignmentGrade($student['student']['id'],$assignment['id'],$assignment['content_id'],$assignment['teacher_id']);
                

                if($assignment_calculation['total_grade'] > 0)
                {
                    $counter++;
                    $total_assignment_grade += $assignment_calculation['total_grade'];
                }

            }

            if($total_assignment_grade > 0)
            {
                $total_score = $total_assignment_grade / $counter;
                $this->student_videos_avg_score += $total_score;
                $this->student_videos_avg_score_counter++;
            }

            $data[] = (int)$total_score;

            foreach($class_assignments as $key => $assignment )
            {
                $assignment_calculation = calculateAssignmentGrade($student['student']['id'],$assignment['id'],$assignment['content_id'],$assignment['teacher_id']);
                $data[] = $assignment_calculation['total_grade'];
                $this->assignment_scores_array[$assignment['id']][] = $assignment_calculation['total_grade'];
            }
        }
        else
        {
            $data[] = '';
            $data[] = '';
            $total_class_avg = 0 ;
    
            if($this->student_videos_avg_score > 0 && $this->student_videos_avg_score_counter > 0 )
            {
                $total_class_avg = $this->student_videos_avg_score / $this->student_videos_avg_score_counter;
            }
            $data[] = (int)$total_class_avg;
            foreach($class_assignments as $key => $assignment )
            {
                $total_video_score = 0;
                $counter_video = 0;
                $avg_video_score = 0;
                foreach($this->assignment_scores_array as $key4 => $assignment_scores)
                {
                if($key4 == $assignment['id'])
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
                $data[] = (int)$avg_video_score;
            }
        }

        return $data;
    }

    public function headings(): array
    {   

        $assignments = AssignToClass::where(['class_id'=>$this->class_id,'teacher_id'=>Auth::User()->id]);

        $start_date = '';
        $due_date = '';
        if(!empty($this->start_date) && $this->start_date != null)
        {
          $start_date = date('Y-m-d',strtotime($this->start_date));

        }

        if(!empty($this->due_date) && $this->due_date != null)
        {
          $due_date =  date('Y-m-d',strtotime($this->due_date));
          $due_date = $due_date.' 23:59:00';
        }

        if(!empty($start_date) && !empty($due_date)){
        $assignments->where('start_date','>=',$start_date)
        ->where('due_date','<=',$due_date);
        }elseif(empty($start_date) && !empty($due_date)){
        $assignments->where('due_date','<=',$due_date);
        }elseif(!empty($start_date) && empty($due_date)){
        $assignments->where('start_date','>=',$start_date);
        }

        if(!empty($this->school_year) && $this->school_year != 'null')
        {
          $future_year = $this->school_year + 1;
          $start_date_year = $this->school_year.'-'.env('SCHOOL_MONTH_START').'-'.env('SCHOOL_DAY_START');
          $end_date_year = $future_year.'-'.env('SCHOOL_MONTH_END').'-'.env('SCHOOL_DAY_END');
          $assignments->where('start_date','>=',$start_date_year)
          ->where('due_date','<=',$end_date_year);
        }

        $assignments = $assignments->get()->toArray();
        $assignment_title_array = [];
       foreach ($assignments as $key => $assignment) 
       {
            $video_id = MyContent::where('id',$assignment['content_id'])->first()->video_id;
            $apiKey = config('services.youtube.api_key');
            $part = 'snippet,contentDetails,statistics';
            $video_info_url = "https://www.googleapis.com/youtube/v3/videos?part=$part&id=$video_id&key=$apiKey";
            $response = Http::get($video_info_url);
            $video_detail = json_decode($response);
            $assignment_title_array[] = $video_detail->items[0]->snippet->title;
       }

        $headings = [

            'First name',
            'Last name',
            'Total score'
        ];

        $headings = array_merge($headings, $assignment_title_array);
        return
        [
            $headings,
        ];
    }
}
