<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class EdlinkIntegration extends Model
{
	public $timestamps = false;
    protected $fillable = ['id','integration_id','enrollment_id'];
}
