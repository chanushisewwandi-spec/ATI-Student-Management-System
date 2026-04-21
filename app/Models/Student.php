<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Student extends Model
{
protected $fillable = ['student_code','first_name','last_name','email','contact_no','address','dob','gender','enrollment_date','class_name','course_id'];


public function course(){
    return $this->belongsTo(Course::class, 'course_id', 'id');
}

public function attendances(){
return $this->hasMany(Attendance::class);
}
}
