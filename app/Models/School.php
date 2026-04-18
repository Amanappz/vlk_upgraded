<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use SoftDeletes;
    protected $fillable = ['name','address','email','contact_person_name','contact_number','referral_code','no_of_users','status','created_at','updated_at','deleted_at','school_uuid','sso_type'];
}
