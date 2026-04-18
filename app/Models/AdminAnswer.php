<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class AdminAnswer extends Model
{
    // use SoftDeletes;
    protected $fillable = ['question_id','answer','status','created_at','updated_at','deleted_at'];
}
