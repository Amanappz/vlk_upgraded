<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class TempMyClass extends Model
{
    // public $timestamps = false;
    protected $fillable = ['class_uuid','class_id','teacher_uuid','teacher_id','assigned_teacher_id','class_switched'];
}
