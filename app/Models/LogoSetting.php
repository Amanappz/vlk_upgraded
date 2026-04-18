<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class LogoSetting extends Model
{
    // use SoftDeletes;
    protected $fillable = ['image','created_at','updated_at'];
}
