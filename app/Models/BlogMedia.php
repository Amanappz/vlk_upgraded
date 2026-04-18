<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class BlogMedia extends Model
{
    protected $table = 'blog_medias';
    // use SoftDeletes;
    protected $fillable = ['blog_id','media_type','media','created_at','updated_at'];
}
