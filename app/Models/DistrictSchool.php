<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class DistrictSchool extends Model
{
    use SoftDeletes;
    protected $fillable = ['district_id','name','address','status','created_at','updated_at','deleted_at','district_school_uuid','sso_type'];
}
