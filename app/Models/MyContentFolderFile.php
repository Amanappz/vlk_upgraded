<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class MyContentFolderFile extends Model
{
    protected $fillable = ['folder_id','teacher_id','file','file_name','link','created_at','updated_at'];
}
