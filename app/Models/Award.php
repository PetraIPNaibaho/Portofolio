<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    protected $fillable = [
        'title',
        'event_name',
        'organizer',
        'location',
        'award_date',
        'description',
        'image_path',
    ];
}
