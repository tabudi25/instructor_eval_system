<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'teacher_id',
        'subject_id',
        'cycle_id',
        'answers',
        'comments',
        'submitted',
        'evaluation_status',
        'forwarded_to_admin',
        'forwarded_to_dean',
        'forwarded_to_teacher',
        'sent_to_teacher',
        'sent_at',
        'sent_by_dean_id',
    ];

    protected $casts = [
        'answers' => 'array',
        'submitted' => 'boolean',
        'forwarded_to_admin' => 'boolean',
        'forwarded_to_dean' => 'boolean',
        'forwarded_to_teacher' => 'boolean',
        'sent_to_teacher' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function isLockedForStudent(): bool
    {
        return $this->submitted === true
            || ($this->evaluation_status ?? '') === 'submitted';
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function sentByDean()
    {
        return $this->belongsTo(User::class, 'sent_by_dean_id');
    }

    public function cycle()
    {
        return $this->belongsTo(EvaluationSchedule::class, 'cycle_id');
    }
}


