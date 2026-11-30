<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObservatoryContact extends Model
{
    protected $fillable = [
        'name',
        'organisation',
        'role',
        'gender',
        'email',
        'phone',
        'linkedin',
        'country',
        'status',
        'registered_at',
        'approved_at',
        'rejected_at',
        'invitation_queued_at',
        'invitation_sent_at',
        'invitation_failed_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'approved_at' => 'datetime',
        'invitation_queued_at' => 'datetime',
        'invitation_sent_at' => 'datetime',
        'invitation_failed_at' => 'datetime',
    ];
}