<?php

namespace App\Jobs;

use App\Mail\ObservatoryGroupInvitation;
use App\Models\GroupRegistration;
use App\Models\ObservatoryContact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class SendObservatoryInvitationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [30, 120, 300];

    public function __construct(
        public int $contactId
    ) {}

    public function handle(): void
    {
        $contact = ObservatoryContact::find($this->contactId);

        if (!$contact || $contact->invitation_sent_at) {
            return;
        }

        $email = $this->normalizeEmail($contact->email);
        $phone = $this->normalizePhone($contact->phone);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException('Invalid contact email.');
        }

        // Recheck registration before sending

        $registrations = GroupRegistration::query()
            ->get(['email', 'phone']);

        $alreadyRegistered = $registrations->contains(
            function ($registration) use ($email, $phone) {

                $registeredEmail = $this->normalizeEmail(
                    $registration->email
                );

                $registeredPhone = $this->normalizePhone(
                    $registration->phone
                );

                return $registeredEmail === $email
                    || (
                        $phone !== ''
                        && $registeredPhone === $phone
                    );
            }
        );

        if ($alreadyRegistered) {
            $contact->update([
                'invitation_queued_at' => null,
            ]);

            return;
        }



    // Get contact gender from database
    $gender = strtoupper(trim((string) $contact->gender));

    // H = Male, F = Female
    $isFemale = ($gender === 'F');

    // Debug gender detection
    logger()->info('OBSERVATORY GENDER CHECK', [
        'contact_id' => $contact->id,
        'contact_name' => $contact->name,
        'database_gender' => $contact->gender,
        'normalized_gender' => $gender,
        'is_female' => $isFemale,
    ]);

    $name = trim((string) $contact->name);

    $firstName = $name !== ''
        ? Str::before($name, ' ')
        : '';

    Mail::to($email)->send(
        new ObservatoryGroupInvitation(
            $firstName,
            $isFemale
        )
    );


        $contact->update([
            'invitation_sent_at' => now(),
            'invitation_queued_at' => null,
            'invitation_failed_at' => null,
        ]);

    }

    public function failed(?Throwable $exception): void
    {
        $contact = ObservatoryContact::find($this->contactId);

        if ($contact && !$contact->invitation_sent_at) {
            $contact->update([
                'invitation_queued_at' => null,
                'invitation_failed_at' => now(),
            ]);
        }
    }

    private function normalizeEmail(?string $email): string
    {
        return Str::lower(trim($email ?? ''));
    }

    private function normalizePhone(?string $phone): string
    {
        $phone = preg_replace('/\D+/', '', $phone ?? '');

        if (str_starts_with($phone, '00212')) {
            $phone = substr($phone, 2);
        }

        if (str_starts_with($phone, '212')) {
            $phone = '0' . substr($phone, 3);
        }

        return $phone;
    }
}
