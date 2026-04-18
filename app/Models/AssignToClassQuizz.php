<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class AssignToClassQuizz extends Model
{
	protected $table = 'assign_to_class_quizzes';
    protected $fillable = ['class_id','file_id','content_type','assign_type','assign_status','teacher_id','quiz_code','created_at','updated_at'];

    public function studentQuizz()
	{
		return $this->hasMany(AssignToStudentQuizz::class,'assigned_id','id');
	}

}
