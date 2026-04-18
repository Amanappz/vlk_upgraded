<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class TeacherSubscription extends Model
{
    use SoftDeletes;
    protected $fillable = ['id','teacher_id','subscription_plan_id','transaction_id','subscription_start_date','subscription_end_date','status','created_at','updated_at','deleted_at'];
}
