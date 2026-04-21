<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['teacher_id', 'course_id', 'day', 'time_slot', 'subject_name', 'class_name'];

    public function teacher(){
        return $this->belongsTo(Teacher::class,'teacher_id');
    }

    public function subject() {
        return $this->belongsTo(Subject::class);
    }
}
