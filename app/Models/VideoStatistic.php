<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class VideoStatistic extends Model
{
    protected $fillable = ['video_id','user_id','watched_count','created_at','updated_at'];

}
