<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = ['teacher_id','student_id','class_name','subject_name','exam_name','marks','grade'];

    public function student(){
        return $this->belongsTo(Student::class);
    }
}
