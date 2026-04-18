<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class LiveAssignmentQuestion extends Model
{
    // use SoftDeletes;
    protected $fillable = ['id','class_id','assignment_id','status','question_id','created_at','updated_at'];
}
