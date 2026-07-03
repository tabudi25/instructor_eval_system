<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    /**
     * Get all users (students and teachers) for this course
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get students for this course
     */
    public function students()
    {
        return $this->hasMany(User::class)->where('role', 'student');
    }

    /**
     * Get teachers for this course
     */
    public function teachers()
    {
        return $this->hasMany(User::class)->where('role', 'teacher');
    }
}
