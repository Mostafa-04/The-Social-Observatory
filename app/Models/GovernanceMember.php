<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceMember extends Model
{
    protected $fillable = [
        'full_name', 'email', 'professional_title',
        'expertise', 'expertise_other', 'biography', 'photo',
        'preferred_languages', 'preferred_language_other',
        'slug', 'publication_consent',
    ];

    protected $casts = [
        'expertise'           => 'array',
        'preferred_languages' => 'array',
        'publication_consent' => 'boolean',
    ];
}
