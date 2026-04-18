<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class BlogFolder extends Model
{
    // use SoftDeletes;
    protected $fillable = ['folder_name','status','created_at','updated_at','deleted_at'];
}
