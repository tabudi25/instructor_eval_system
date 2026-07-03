<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'text',
        'active',
        'approved',
        'submitted_by_role',
        'approved_by',
    ];

    protected $casts = [
        'active' => 'boolean',
        'approved' => 'boolean',
    ];
}


