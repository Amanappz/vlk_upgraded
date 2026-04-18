<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class AssignToClassFile extends Model
{
	protected $table = 'assign_to_class_files';
    protected $fillable = ['class_id','file_id','content_type','assign_type','assign_status','teacher_id','created_at','updated_at'];

    public function studentFile()
	{
		return $this->hasMany(AssignToStudentFile::class,'assigned_id','id');
	}

}
