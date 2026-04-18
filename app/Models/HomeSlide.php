<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class HomeSlide extends Model
{
    // use SoftDeletes;
    protected $fillable = ['heading','content','section','section_type','created_at','updated_at'];
}
