<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $table = 'teachers';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'course_code',
        'experience',
        'classes_count'
    ];

    protected $attributes = [
        'classes_count' => 0,
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
