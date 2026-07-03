<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'course_id',
        'teacher_id',
        'year_level',
        'semester',
        'subject_type',
        'description',
    ];

    /**
     * Get the course that owns this subject
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the teacher (instructor) assigned to this subject
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id')->where('role', 'teacher');
    }

    /**
     * Get all users (students) assigned to this subject
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'user_subjects')
            ->withPivot('semester')
            ->withTimestamps();
    }
}


