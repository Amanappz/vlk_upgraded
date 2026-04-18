<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Auth;
use App\Models\StudentClass;
use App\Models\VideoStatistic;
use Illuminate\Support\Facades\Http;

class TeacherStudentsExport implements FromCollection, WithMapping, WithHeadings,ShouldAutoSize,WithEvents
{
	use Exportable;

	function __construct($teacher_id,$from_date,$to_date,$start_date,$end_date)
    {
        $this->teacher_id = $teacher_id;
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
   public function collection()
    {
        if(!empty($this->from_date) && !empty($this->to_date))
        {
            $students = StudentClass::join('users','student_classes.student_id','=','users.id')
                                ->join('my_classes','student_classes.class_id','=','my_classes.id')
                                ->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
                                ->where('my_classes.teacher_id','=',$this->teacher_id)
                                ->where('my_classes.status','=','active')
                                ->where('my_classes.deleted_at',null)
                                ->where('users.role_id',2)
                                ->where('users.deleted_at','=',null)
                                ->whereBetween('video_statistics.created_at', array($this->from_date, $this->to_date))
                                ->select('users.*','my_classes.class_code')
                                ->groupBy('student_classes.student_id')
                                ->get();

            $total_videos_watched = StudentClass::join('users','student_classes.student_id','=','users.id')
                            ->join('my_classes','student_classes.class_id','=','my_classes.id')
                            ->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
                            ->where('my_classes.teacher_id','=',$this->teacher_id)
                            ->where('my_classes.status','=','active')
                            ->where('my_classes.deleted_at',null)
                            ->where('users.role_id',2)
                            ->where('users.deleted_at','=',null)
                             ->whereBetween('video_statistics.created_at', array($this->from_date, $this->to_date))
                            ->groupBy('video_statistics.video_id')
                            ->get();
        }

        else
        {
            $students = StudentClass::join('users','student_classes.student_id','=','users.id')
                            ->join('my_classes','student_classes.class_id','=','my_classes.id')
                            ->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
                            ->where('my_classes.teacher_id','=',$this->teacher_id)
                            ->where('my_classes.status','=','active')
                            ->where('my_classes.deleted_at',null)
                            ->where('users.role_id',2)
                            // ->whereBetween('users.created_at', array($this->start_date, $this->end_date))
                            ->where('assign_to_classes.start_date','>=',$this->start_date)
                            ->where('assign_to_classes.due_date','<=',$this->end_date)
                            ->select('users.*','my_classes.class_code')
                            ->groupBy('student_classes.student_id')
                            ->get();

            $total_videos_watched = StudentClass::join('users','student_classes.student_id','=','users.id')
                            ->join('my_classes','student_classes.class_id','=','my_classes.id')
                            ->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
                            ->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
                            ->where('my_classes.teacher_id','=',$this->teacher_id)
                            ->where('my_classes.status','=','active')
                            ->where('my_classes.deleted_at',null)
                            ->where('users.role_id',2)
                            // ->whereBetween('users.created_at', array($this->start_date, $this->end_date))
                            ->where('assign_to_classes.start_date','>=',$this->start_date)
                            ->where('assign_to_classes.due_date','<=',$this->end_date)
                            ->groupBy('video_statistics.video_id')
                            ->get(); 
        }
        
        $total_views = 0;

        if(!empty($this->from_date) && !empty($this->to_date))
        {
          foreach ($students as $key => $student) 
          {
            $user_total_views = VideoStatistic::where('user_id',$student->id)
            ->whereBetween('created_at', array($this->from_date, $this->to_date))
            ->sum('watched_count');
              $total_views += $user_total_views;
          }  
        }
        else
        {
            foreach ($students as $key => $student) 
            {
                $user_total_views = VideoStatistic::where('user_id',$student->id)
                ->whereBetween('created_at', array($this->start_date, $this->end_date))
                ->sum('watched_count');
                $total_views += $user_total_views;    
            }   
        }
        
        
        foreach ($students->toArray() as $key => $student)
        {
            if($key == 0)
            {
                $students[$key]['total_videos_watched'] = count($total_videos_watched);
                $students[$key]['total_views'] = $total_views;
            }
            else
            {
                $students[$key]['total_videos_watched'] = "";
                $students[$key]['total_views'] = "";
            }
            
        }
        return $students;
    }

    public function map($students): array
    {
        $data[] = $students->first_name;
        $data[] = $students->last_name;
        $data[] = $students->email;
        $data[] = $students->mobile_no != null ? $students->mobile_no : 'N/A';
        $data[] = $students->role_id == 2 ? 'Student' : 'N/A';
        $classes = StudentClass::join('my_classes','student_classes.class_id','=','my_classes.id')
                            ->where('student_classes.student_id','=',$students->id)
                            ->pluck('my_classes.class_code')
                            ->toArray();
        $data[] = implode(",",$classes);
        $data[] = date('d-m-Y',strtotime($students->created_at));
        $data[] = $students->total_views;
        $data[] = $students->total_videos_watched;

        return $data;
    }

    public function headings(): array
    {   

        $headings = [

            'First Name',
            'Last Name',
            'Email',
            'Mobile No.',
            'Role',
            'Class Codes',
            'Registered at',
            'TOTAL STUDENT VIEWS',
            'TEACHER UNIQUE VIDEOS USED',
        ];
        return
        [
           $headings
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class=> function(AfterSheet $event) {
                $event->sheet->getStyle('A1:I1')->applyFromArray([
                    'font' => [
                        'bold' => true
                    ]
                ]);
            },
        ];
    }
}
