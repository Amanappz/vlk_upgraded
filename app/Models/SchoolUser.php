<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class SchoolUser extends Model
{
    // use SoftDeletes;
    protected $fillable = ['user_id','school_id','created_at','updated_at','deleted_at'];
}
