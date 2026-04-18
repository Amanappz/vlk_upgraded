<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use SoftDeletes;
    protected $fillable = ['id','name','status','created_at','updated_at','deleted_at'];
}
