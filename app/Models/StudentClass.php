<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class StudentClass extends Model
{
    protected $fillable = ['id','student_id','class_id','created_at','updated_at','sso_type'];

    public function class()
	{
		return $this->hasOne(MyClass::class,'id','class_id');
	}

	public function students()
	{
		return $this->hasMany(User::class,'id','student_id');
	}

	public function student()
	{
		return $this->hasOne(User::class,'id','student_id');
	}
}
