<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'course_id',
        'year_level',
        'active',
        'locked_at',
        'lock_reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'locked_at' => 'datetime',
    ];

    /**
     * Check user role helpers.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isGuidance(): bool
    {
        return $this->role === 'guidance';
    }
    
    // Keep isHr for backward compatibility
    public function isHr(): bool
    {
        return $this->role === 'guidance' || $this->role === 'hr';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isDean(): bool
    {
        return $this->role === 'dean';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Relationships
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'student_id');
    }

    public function receivedEvaluations()
    {
        return $this->hasMany(Evaluation::class, 'teacher_id');
    }

    /**
     * Get subjects assigned to this user (student)
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'user_subjects')
            ->withPivot('semester')
            ->withTimestamps();
    }

    /**
     * Get subjects taught by this user (teacher/instructor)
     */
    public function taughtSubjects()
    {
        return $this->hasMany(Subject::class, 'teacher_id');
    }

    /**
     * Check if user is locked
     */
    public function isLocked(): bool
    {
        return $this->locked_at !== null;
    }

    /**
     * Lock the user account
     */
    public function lock($reason = null): void
    {
        $this->update([
            'locked_at' => now(),
            'lock_reason' => $reason,
            'active' => false,
        ]);
    }

    /**
     * Unlock the user account
     */
    public function unlock(): void
    {
        $this->update([
            'locked_at' => null,
            'lock_reason' => null,
            'active' => true,
        ]);
    }
}
