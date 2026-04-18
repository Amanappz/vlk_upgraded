<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use SoftDeletes;
    protected $fillable = ['folder_name','parent_folder_id','teacher_id','status','created_at','updated_at','deleted_at'];

    public function folderVideo()
	{
		return $this->hasMany(FolderVideo::class,'user_id','user_id');
	}
}
