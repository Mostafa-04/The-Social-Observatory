<?php

namespace App\Jobs;

use App\Mail\GroupMigrationMail;
use App\Models\GroupRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class SendGroupMigrationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 60;

    public array $backoff = [60, 300];

    public function __construct(
        public int $registrationId
    ) {}

    public function handle(): void
    {
        $registration = GroupRegistration::find($this->registrationId);

        if (!$registration || $registration->status !== GroupRegistration::STATUS_ACTIVE) {
            return;
        }

        // Déjà envoyé : on ne renvoie jamais.
        if ($registration->migration_email_sent_at !== null) {
            return;
        }

        $group = config("group_migration.groups.{$registration->group_type}");

        // Cette inscription ne fait pas partie de la campagne.
        if (!$group) {
            return;
        }

        $optoutUrl = URL::temporarySignedRoute(
            'group-registrations.withdraw.confirm',
            now()->addDays(30),
            ['registration' => $registration->id]
        );

        Mail::to($registration->email)->send(
            new GroupMigrationMail($registration, $group, $optoutUrl)
        );

        $registration->forceFill([
            'migration_email_sent_at' => now(),
        ])->save();
    }

    public function failed(\Throwable $exception): void
    {
        GroupRegistration::whereKey($this->registrationId)
            ->whereNull('migration_email_sent_at')
            ->update(['migration_email_queued_at' => null]);

        Log::error('Group migration email failed', [
            'registration_id' => $this->registrationId,
            'error' => $exception->getMessage(),
        ]);
    }
}