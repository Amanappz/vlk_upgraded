<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class LiveClassStudent extends Model
{
    // use SoftDeletes;
    protected $fillable = ['id','class_id','assignment_id','student_id','student_is_live','created_at','updated_at'];

    public function student()
	{
		return $this->hasOne(User::class,'id','student_id');
	}
}
