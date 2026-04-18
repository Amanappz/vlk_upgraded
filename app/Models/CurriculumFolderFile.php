<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class CurriculumFolderFile extends Model
{
    protected $fillable = ['folder_id','admin_id','file','file_name','folder_index','link','is_downloadable','is_viewable','file_type','state_id','created_at','updated_at'];

    public function stateFile()
	{
		return $this->hasOne(StateCurriculumFolderFile::class,'file_id','id');
	}
}
