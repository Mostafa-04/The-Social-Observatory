<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceMember extends Model
{
    protected $fillable = [

        // Identity
        'full_name',
        'email',
        'phone',
        'country',
        'african_region',

        // Governance instance
        'governance_instance',
        'thematic_committee',

        // Professional profile
        'organization',
        'current_position',
        'professional_title',
        'personal_capacity',

        // Expertise
        'expertise',
        'expertise_other',
        'skills',
        'skills_other',
        'sectors',

        // Biography
        'biography',
        'biography_fr',
        'biography_en',
        'biography_long',

        // Links
        'linkedin_url',
        'publications_url',

        // Photo
        'photo',

        // Languages and availability
        'preferred_languages',
        'preferred_language_other',
        'working_languages',
        'preferred_language',
        'availability',

        // Engagement
        'charter_accepted',
        'conflict_of_interest',
        'accessibility_needs',
        'invited_by',

        // Consents
        'data_processing_consent',
        'publication_consent',
        'communications_consent',

        // Other
        'slug',

        'sectors_other', 'working_language_other', 'no_conflict_of_interest', 'has_disability',
    ];

    protected $casts = [
        'expertise' => 'array',
        'skills' => 'array',
        'sectors' => 'array',
        'preferred_languages' => 'array',
        'working_languages' => 'array',

        'personal_capacity' => 'boolean',
        'charter_accepted' => 'boolean',
        'data_processing_consent' => 'boolean',
        'publication_consent' => 'boolean',
        'communications_consent' => 'boolean',
        'no_conflict_of_interest' => 'boolean',
        'has_disability' => 'boolean',
    ];
}
