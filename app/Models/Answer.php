<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    // use SoftDeletes;
    protected $fillable = ['question_id','answer','feedback','status','created_at','updated_at','deleted_at'];
}
