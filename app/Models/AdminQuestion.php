<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class AdminQuestion extends Model
{
    // use SoftDeletes;
    protected $fillable = ['admin_id','video_id','content_id','marker_id','question','question_type','correct_answer_id','correct_answer_option','question_timing','video_duration','progress_bar_filled','status','created_at','updated_at','deleted_at'];

	public function answer()
	{
		return $this->hasMany(AdminAnswer::class,'question_id','id');
	}

	public function answers()
	{
		return $this->hasMany(AdminAnswer::class,'question_id','id');
	}
	
	public function marker()
    {
        return $this->belongsTo(Marker::class);
    }

}
