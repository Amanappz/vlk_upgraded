<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    // use SoftDeletes;
    protected $fillable = ['key','value','created_at','updated_at'];
}
