<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class FileActionLog extends Model
{
    protected $fillable = ['curriculum_folder_id','folder_id','folder_path','file_id','file_name','action_type','user_id','district_id','school_id','created_at','updated_at'];
}
