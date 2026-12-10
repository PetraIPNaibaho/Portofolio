<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'role',
        'organization',
        'type',
        'period',
        'location',
        'description',
        'skills',
        'sort_order',
    ];

    protected $casts = [
        'skills' => 'array',
    ];
}
