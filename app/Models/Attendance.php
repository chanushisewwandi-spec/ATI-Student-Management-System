<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['teacher_id','student_id','course_id','class_name','subject_name','date','status','note'];

    protected $dates = ['date'];

    public function student(){
        return $this->belongsTo(Student::class);
    }
}
