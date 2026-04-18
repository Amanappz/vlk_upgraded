<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class StatesDeletedFolder extends Model
{
    // use SoftDeletes;
    protected $fillable = ['state_id','folder_id','created_at','updated_at'];
}
