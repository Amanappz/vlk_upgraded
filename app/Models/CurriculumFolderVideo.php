<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class CurriculumFolderVideo extends Model
{
    protected $fillable = ['folder_id','admin_id','video_id','video_type','state_id','created_at','updated_at'];
}
