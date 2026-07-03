<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_year',
        'semester',
        'start_date',
        'end_date',
        'min_rating',
        'max_rating',
        'is_active',
        'started_at',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'started_at' => 'datetime',
    ];
}

