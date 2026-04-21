<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherProfile extends Model
{
    use HasFactory;

    protected $table = 'teacher_profiles';

    protected $fillable = [
        'user_id',
        'phone',
        'bio',
        'office_hours',
        'avatar_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
