<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class LiveVideoStatistic extends Model
{
    protected $fillable = ['video_id','role_id','user_id','watched_count','created_at','updated_at'];

}
