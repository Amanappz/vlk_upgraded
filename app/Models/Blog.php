<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    // use SoftDeletes;
    protected $fillable = ['heading','sub_heading','video_url','content','created_at','updated_at'];

    public function blogMedia()
	{
		return $this->hasMany(BlogMedia::class,'blog_id','id');
	}
}
