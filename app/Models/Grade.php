<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use SoftDeletes;
    protected $fillable = ['id','name','status','created_at','updated_at','deleted_at','short_grade'];

    public function gardeTeacher()
	{
		return $this->hasMany(TeacherGradeSubject::class,'grade_id','id');
	}
}
