<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Question;

class Marker extends Model
{
    protected $fillable = [
        'video_id',
        'time',
    ];
    
   public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function adminQuestions()
    {
        return $this->hasMany(AdminQuestion::class);
    }
}
