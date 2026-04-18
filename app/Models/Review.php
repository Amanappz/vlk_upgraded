<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    // use SoftDeletes;
    protected $fillable = ['image','comment','reviewer','ratings','profession','email','created_at','updated_at'];
}
