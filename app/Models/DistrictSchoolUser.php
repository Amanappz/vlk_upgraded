<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class DistrictSchoolUser extends Model
{
    // use SoftDeletes;
    protected $fillable = ['district_id','school_id','user_id','created_at','updated_at','sso_type'];
}
