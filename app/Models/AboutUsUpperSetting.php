<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class AboutUsUpperSetting extends Model
{
    // use SoftDeletes;
    protected $fillable = ['section','image','heading','sub_heading','content','member_name','member_designation','status','created_at','updated_at'];
}
