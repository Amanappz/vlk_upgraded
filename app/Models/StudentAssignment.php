<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class StudentAssignment extends Model
{
    protected $fillable = ['id','student_id','class_id','assignment_id','question_id','answer_id','open_end_answer','answer_status','created_at','updated_at'];

    public function last_question()
	{
		return $this->hasOne(Question::class,'id','question_id');
	}


}
