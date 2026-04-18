<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class MyContent extends Model
{
    // use SoftDeletes;
    protected $fillable = ['user_id','video_id','video_start_time','video_end_time','status','created_at','updated_at','deleted_at'];
}
