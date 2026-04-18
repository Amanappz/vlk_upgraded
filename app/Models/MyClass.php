<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class MyClass extends Model
{
    // use SoftDeletes;
    protected $fillable = ['id','name','description','teacher_id','grade_id','subject_id','class_type','status','class_archived','class_code','is_live','live_assignment_id','assignment_live','created_at','updated_at','deleted_at','class_uuid','sso_type'];


    public function teacher()
	{
		return $this->hasOne(User::class,'id','teacher_id');
	}

	public function students()
	{
		return $this->hasMany(StudentClass::class,'class_id','id');
	}

	public function students_info()
  	{
	    return $this->hasManyThrough(
	      User::class,
	      StudentClass::class,
	      'class_id',
	      'id',
	      'id',
	      'student_id'
	    );
  	}


}
