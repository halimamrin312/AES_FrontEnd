<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'name',
        'file_count',
        'rmse_avg',
        'mae_avg',
        'pairs',
    ];

    protected $casts = [
        'pairs'      => 'array',
        'rmse_avg'   => 'decimal:4',
        'mae_avg'    => 'decimal:4',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
