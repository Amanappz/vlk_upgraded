<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use SoftDeletes;
    protected $fillable = ['id','name','description','plan_type','validity_in_months','price','status','action_by','created_at','updated_at','deleted_at'];
}
