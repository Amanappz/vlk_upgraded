<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class FolderVideo extends Model
{
    protected $fillable = ['folder_id','user_id','video_id','content_id','created_at','updated_at'];
}
