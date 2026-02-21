<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublishToken extends Model
{
    protected $fillable = [
        'publish_file',
        'token',
        'is_used',
        'used_at',
    ];
}
