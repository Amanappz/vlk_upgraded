<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class CurriculumFolder extends Model
{
    // use SoftDeletes;
    protected $fillable = ['folder_name','folder_index','parent_folder_id','admin_id','status','folder_type','state_id','created_at','updated_at','deleted_at'];

    public function folderVideo()
	{
		return $this->hasMany(FolderVideo::class,'user_id','user_id');
	}

	public function stateFolder()
	{
		return $this->hasOne(StateCurriculumFolder::class,'folder_id','id');
	}
}
