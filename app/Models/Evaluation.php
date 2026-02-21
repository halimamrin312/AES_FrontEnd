<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'name',
        'ai_answer_file',
        'human_reference_file',
        'total_questions',
        'rmse',
        'mae',
        'details'
    ];

    protected $casts = [
        'details' => 'array',
        'rmse' => 'decimal:4',
        'mae' => 'decimal:4',
    ];
}
