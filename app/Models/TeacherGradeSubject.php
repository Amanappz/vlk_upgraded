<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class TeacherGradeSubject extends Model
{
    protected $table = 'teacher_grades_subjects';
    protected $fillable = ['id','teacher_id','grade_id','subject_id','created_at','updated_at'];
}
