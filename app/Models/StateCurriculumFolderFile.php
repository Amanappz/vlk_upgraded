<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class StateCurriculumFolderFile extends Model
{
    use SoftDeletes;
    protected $fillable = ['state_id','file_id','file_name','created_at','updated_at','deleted_at'];
}
