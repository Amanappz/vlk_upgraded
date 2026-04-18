<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class TempStudentClass extends Model
{
    public $timestamps = false;
    protected $fillable = ['id','student_id','class_id'];
}
