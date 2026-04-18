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
use App\Models\VideoStatistic;
use App\Models\User;
use App\Models\StudentClass;
use App\Models\DistrictSchoolUser;
use Illuminate\Support\Facades\Http;

class UsersExport implements FromCollection, WithMapping, WithHeadings,ShouldAutoSize,WithEvents
{
	use Exportable;

	function __construct($school_code,$district_id,$school_id,$from_date,$to_date,$start_date,$end_date)
    {
        $this->school_code = $school_code;
        $this->district_id = $district_id;
        $this->school_id = $school_id;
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
        if(!empty($this->school_code))
        {
          $value = true; 
          if(!empty($this->from_date) && !empty($this->to_date))
          {
            $users = VideoStatistic::join('users','video_statistics.user_id','=','users.id')
            ->join('district_school_users','users.id','=','district_school_users.user_id')
            ->where('users.role_id','!=',3)
            ->where('users.deleted_at',null)
            ->where('district_school_users.district_id','=',$this->school_code)
            // ->where('users.referal_code',$this->school_code)
            ->whereBetween('video_statistics.created_at', array($this->from_date, $this->to_date))
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
            ->groupBy('video_statistics.user_id')->get();
          }
          else
          {
            $users = User::join('district_school_users','users.id','=','district_school_users.user_id')
            ->leftjoin('video_statistics','users.id','=','video_statistics.user_id')
            ->leftjoin('my_classes','users.id','=','my_classes.teacher_id')
            ->leftjoin('student_classes','my_classes.id','=','student_classes.class_id')
            ->where('district_school_users.district_id','=',$this->school_code)
            ->where('users.role_id','!=',3)
            // ->where('users.referal_code',$this->school_code)
            ->where('users.deleted_at',null)
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'),'student_classes.student_id')
            ->groupBy('users.id')->get();
          }
        }
        elseif (isset($this->district_id) && isset($this->school_id) && $this->district_id != 'undefined' && $this->school_id != 'undefined') 
        {
          $value = true; 
          if(!empty($this->from_date) && !empty($this->to_date))
          {
            $users = VideoStatistic::join('users as u','video_statistics.user_id','=','u.id')
            ->join('district_school_users','video_statistics.user_id','=','district_school_users.user_id')
            ->join('users','district_school_users.user_id','=','users.id')
            ->join('schools','district_school_users.district_id','=','schools.id')
            ->join('district_schools','district_school_users.school_id','=','district_schools.id')
            ->where('district_school_users.district_id','=',$this->district_id)
            ->where('district_school_users.school_id','=',$this->school_id)
            ->where('users.role_id','!=',3)
            ->where('users.deleted_at',null)
            ->whereBetween('video_statistics.created_at', array($this->from_date, $this->to_date))
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
          ->groupBy('video_statistics.user_id')->get();
          }
          else
          {
            $users = DistrictSchoolUser::join('users','district_school_users.user_id','=','users.id')
            ->join('schools','district_school_users.district_id','=','schools.id')
            ->join('district_schools','district_school_users.school_id','=','district_schools.id')
            ->where('district_school_users.district_id','=',$this->district_id)
            ->where('district_school_users.school_id','=',$this->school_id)
            ->where('users.role_id','!=',3)
            ->where('users.deleted_at',null)
            ->select('users.*')
            ->get();
          }
        }
        else
        { 
          $value = false; 
          if(!empty($this->from_date) && !empty($this->to_date))
          {
            $users = VideoStatistic::join('users','video_statistics.user_id','=','users.id')
            ->where('users.role_id','!=',3)
            ->where('users.deleted_at',null)
            ->whereBetween('video_statistics.created_at', array($this->from_date, $this->to_date))
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'))
            ->groupBy('video_statistics.user_id')->get();
          }
          else
          {
            $users = User::leftjoin('video_statistics','users.id','=','video_statistics.user_id')
            ->leftjoin('my_classes','users.id','=','my_classes.teacher_id')
            ->leftjoin('student_classes','my_classes.id','=','student_classes.class_id')
            ->where('users.role_id','!=',3)->where('users.deleted_at',null)
            ->select('users.*',\DB::raw('SUM(video_statistics.watched_count) as total_views'),'student_classes.student_id')
            ->groupBy('users.id')->get();
          }   
        }

        $users_id = [];
        $total_views = 0;

        if(!empty($this->from_date) && !empty($this->to_date))
        {
          $users_id = array_column($users->toArray(), 'id');
             
          $total_views = VideoStatistic::whereIn('user_id',$users_id)
          ->whereBetween('created_at', array($this->from_date, $this->to_date))
          ->sum('watched_count');

          $total_videos_watched =  VideoStatistic::whereIn('user_id',$users_id)
          ->whereBetween('created_at', array($this->from_date, $this->to_date))
          ->groupBy('video_id')->get();    
        }
        else
        {
          $users_id = array_column($users->toArray(), 'id');

          $total_views = VideoStatistic::whereIn('user_id',$users_id)
            ->whereBetween('created_at', array($this->start_date, $this->end_date))
            ->sum('watched_count');
          $total_videos_watched = VideoStatistic::whereIn('user_id',$users_id)
          ->whereBetween('created_at', array($this->start_date, $this->end_date))
          ->groupBy('video_id')->get();
        }

        $total_students = StudentClass::join('users','student_classes.student_id','=','users.id')
                                ->join('my_classes','student_classes.class_id','=','my_classes.id')
                                ->whereIn('my_classes.teacher_id',$users_id)
                                ->where('my_classes.status','=','active')
                                ->where('my_classes.deleted_at',null)
                                ->where('users.role_id',2)
                                ->select('users.*')
                                ->groupBy('student_classes.student_id');
          if(!empty($this->from_date) && !empty($this->to_date))
          {
            $total_students->join('video_statistics','student_classes.student_id','=','video_statistics.user_id')
           ->whereBetween('video_statistics.created_at', array($this->from_date, $this->to_date)) ;        
          }
          else
          {
            $total_students->join('assign_to_classes','student_classes.class_id','=','assign_to_classes.class_id')
           ->where('assign_to_classes.start_date','>=',$this->start_date)
           ->where('assign_to_classes.due_date','<=',$this->end_date);
          // ->whereBetween('users.created_at', array($this->start_date, $this->end_date));
          }

          $total_students =  $total_students->get();


          $total_student_views = 0;

          if($value === true)
          {
            if(!empty($this->from_date) && !empty($this->to_date))
            {
              foreach ($total_students as $key => $student) 
              {
                $student_total_views = VideoStatistic::where('user_id',$student->id)
                ->whereBetween('created_at', array($this->from_date, $this->to_date))
                ->sum('watched_count');
                $total_student_views += $student_total_views;    
              }  
            }
            else
            {
              foreach ($total_students as $key => $student) 
              {
                $student_total_views = VideoStatistic::where('user_id',$student->id)
                ->whereBetween('created_at', array($this->start_date, $this->end_date))
                ->sum('watched_count');
                $total_student_views += $student_total_views;    
              } 
            }
          }
          

        foreach ($users->toArray() as $key => $user)
        {
            if($key == 0)
            {
                $users[$key]['total_views'] = $total_views;
                $users[$key]['total_videos_watched'] = count($total_videos_watched);
                $users[$key]['total_student_views'] = $total_student_views;
            }
            else
            {
                $users[$key]['total_views'] = "";
                $users[$key]['total_videos_watched'] = "";
                $users[$key]['total_student_views'] = "";
            }
            
        }
        return $users;
    }

    public function map($users): array
    {
        $data[] = $users->first_name;
        $data[] = $users->last_name;
        $data[] = $users->email;
        $data[] = $users->mobile_no != null ? $users->mobile_no : 'N/A';
        if($users->role_id == '1')
        {
          $role =  'Teacher';
        }
        elseif ($users->role_id == '2') 
        {
          $role =  'Student';
        }
        elseif ($users->role_id == '4') 
        {
          $role =  'District Management';
        }
        $data[] = $role;
        $data[] = date('d-m-Y',strtotime($users->created_at));
        $data[] = $users->total_views;
        $data[] = $users->total_videos_watched;
        $data[] = $users->total_student_views;

        return $data;
    }

    public function headings(): array
    {   
        if(!empty($this->school_code))
        {
          $headings = [

            'First Name',
            'Last Name',
            'Email',
            'Mobile No.',
            'Role',
            'Registered at',
            'TOTAL DISTRICT TEACHER PRESENTATIONS',
            'DISTRICT UNIQUE VIDEOS USED',
            'TOTAL DISTRICT STUDENT VIEWS',
          ];
        }
        elseif (isset($this->district_id) && isset($this->school_id) && $this->district_id != 'undefined' && $this->school_id != 'undefined') 
        {
          $headings = [

            'First Name',
            'Last Name',
            'Email',
            'Mobile No.',
            'Role',
            'Registered at',
            'TOTAL SCHOOL TEACHER PRESENTATIONS',
            'SCHOOL UNIQUE VIDEOS USED',
            'TOTAL SCHOOL STUDENT VIEWS',
          ];
        }
        else
        {
          $headings = [

            'First Name',
            'Last Name',
            'Email',
            'Mobile No.',
            'Role',
            'Registered at',
            'ALL DISTRICTS STUDENT/TEACHER VIEWS',
            'ALL DISTRICTS UNIQUE VIDEOS USED',
          ];
        }
        
        return
        [
           $headings
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class=> function(AfterSheet $event) {
                $event->sheet->getStyle('A1:J1')->applyFromArray([
                    'font' => [
                        'bold' => true
                    ]
                ]);
            },
        ];
    }
}
