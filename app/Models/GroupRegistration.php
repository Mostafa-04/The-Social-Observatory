<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_type',
        'full_name',
        'email',
        'gender',
        'linkedin_url',
        'cv_path',
        'presentation',
        'expertise_domain',
        'motivation',
        'country',
        'organisation',
        'role',
        'phone',
        'status',
        'declined_at',
        'migration_email_queued_at',
        'migration_email_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'declined_at' => 'datetime',
            'migration_email_queued_at' => 'datetime',
            'migration_email_sent_at' => 'datetime',
        ];
    }

    public const STATUS_ACTIVE = 'active';
    public const STATUS_DECLINED = 'declined';

    /**
     * Les 8 groupes de travail de The Social Observatory.
     */
    public const GROUPS = [

        // LES CINQ PILIERS VERTICAUX

        'human_capital' => 'Capital humain et travail',

        'gender_inclusion' => 'Genre, inclusion et capacités diverses',

        'health_social_protection' => 'Santé, protection sociale et transitions démographiques',

        'mobility_migration' => 'Mobilité, migration et diaspora',

        'governance_democracy' => 'Gouvernance, démocratie et contrat social',

        // LES TROIS FORCES TRANSVERSALES

        'ai_technology' => 'Intelligence artificielle, technologies et souveraineté numérique',

        'climate_sustainability' => 'Climat, durabilité et justice environnementale',

        'territories_implementation' => 'Territoires, légitimité et mise en œuvre',
    ];

    public function getGroupLabelAttribute(): string
    {
        return self::GROUPS[$this->group_type] ?? $this->group_type;
    }
}
