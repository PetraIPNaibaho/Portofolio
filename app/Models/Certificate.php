<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'title',
        'issuer',
        'issued_date',
        'credential_id',
        'credential_url',
        'image_path',
        'category',
    ];
}
