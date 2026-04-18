<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name','last_name', 'email','district','password','referal_code','role_id','social_login_id','mobile_no','mobile_code','status','profile_image','school_name','expired_at','user_type','sso_id','district_id','sso_type','state_all'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function school()
    {
        return $this->hasOne(SchoolUser::class,'user_id','id');
    }

    public function districtSchoolUser()
    {
        return $this->hasOne(DistrictSchoolUser::class,'user_id','id');
    }

    public function videoStaticsUsers()
    {
        return $this->hasMany(VideoStatistic::class,'user_id','id');
    }

    public function myClassesUsers()
    {
        return $this->hasMany(MyClass::class,'teacher_id','id');
    }
}
