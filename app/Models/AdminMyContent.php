<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class AdminMyContent extends Model
{
    // use SoftDeletes;
    protected $fillable = ['content_id','admin_id','video_id','video_start_time','video_end_time','status','created_at','updated_at','deleted_at'];
}
