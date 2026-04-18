<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class AssignToClass extends Model
{
    protected $fillable = ['class_id','content_id','assign_type','assign_status','start_date','due_date','prevent_skipping','turn_on_cc','teacher_id','created_at','updated_at'];

    public function complete_assignments()
	{
		return $this->hasMany(AssignToStudent::class,'assigned_id','id');
	}
}
