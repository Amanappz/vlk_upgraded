<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class StateCurriculumFolder extends Model
{
    use SoftDeletes;
    protected $fillable = ['state_id','folder_id','folder_name','created_at','updated_at','deleted_at'];
}
