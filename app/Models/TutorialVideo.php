<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class TutorialVideo extends Model
{
    // use SoftDeletes;
    protected $fillable = ['video_url','video_title','video_description','status','created_at','updated_at'];
}
