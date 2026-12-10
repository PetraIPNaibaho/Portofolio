<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'description',
        'tech_stack',
        'image_path',
        'demo_url',
        'repo_url',
        'sort_order',
    ];

    protected $casts = [
        'tech_stack' => 'array',
    ];
}
