<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class AssignToStudentQuizz extends Model
{
	protected $table = 'assign_to_student_quizzes';
    protected $fillable = ['student_id','assigned_id','created_at','updated_at'];

    public function students()
	{
		return $this->hasMany(User::class,'id','student_id');
	}

	public function student()
	{
		return $this->hasOne(User::class,'id','student_id');
	}
}
