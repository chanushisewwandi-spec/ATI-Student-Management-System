<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'code',
        'description',
        'duration',
        'status',
        'teacher_id',
    ];

    /**
     * පාඨමාලාවට අදාළ විෂයන් ලබා ගැනීම.
     * (Subject Model එකේ course_id foreign key එක ඇති බව උපකල්පනය කෙරේ)
     */
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    /** course ekt adala instructor select kirima */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $lastId = static::max('id');
            if ($lastId) {
                $numericPart = (int) str_replace('C-', '', $lastId);
                $newId = $numericPart + 1;
            } else {
                $newId = 1;
            }
            $model->id = 'C-' . str_pad($newId, 3, '0', STR_PAD_LEFT);
        });
    }

    // Course එකකට ඇතුළත් විය හැකි උපරිම සිසුන් ගණන
    public function getCapacityAttribute()
    {
        return 40;
    }

    // දැනට සිටින සිසුන් ගණන ලබා ගැනීමට shortcut එකක්
    public function getEnrolledCountAttribute()
    {
        return $this->students()->count();
    }
}
