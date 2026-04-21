<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'name',
        'class_name',
        'teacher_id',
        'student_id',
    ];

    public function teacher(): BelongsTo
    {
        // Teacher model එකට සම්බන්ධ කළා
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function students()
    {
        // course_id එක පාවිච්චි කර සිසුන් සම්බන්ධ කිරීම
        return $this->hasMany(Student::class, 'course_id', 'course_id');
    }

    public function schedules()
    {
        // course_id එක පාවිච්චි කර schedules සම්බන්ධ කිරීම
        return $this->hasMany(Schedule::class, 'course_id', 'course_id');
    }

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order', 'asc');
    }


}
