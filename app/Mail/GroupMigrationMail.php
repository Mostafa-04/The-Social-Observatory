<?php

namespace App\Mail;

use App\Models\GroupRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class GroupMigrationMail extends Mailable
{
    use Queueable;

    public function __construct(
        public GroupRegistration $registration,
        public array $group,
        public string $optoutUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'De la dynamique du Livre Blanc « Le Maroc Social 2030 » à l’Institution L’Observatoire Social / The Social Observatory / المرصد الاجتماعي'
        );
    }

    public function content(): Content
    {
        $gender = mb_strtolower(trim((string) $this->registration->gender));

        $isFemale = in_array($gender, ['female', 'femme', 'f', 'madame', 'mme'], true);

        $salutation = ($isFemale ? 'Chère ' : 'Cher ') . $this->registration->full_name . ',';

        return new Content(
            view: 'emails.group-migration',
            with: [
                'salutation' => $salutation,
                'groupeMs2030' => $this->group['old_group'],
                'groupeObservatoire' => $this->group['new_group'],
                'perimetreGroupe' => $this->group['scope'],
                'optoutUrl' => $this->optoutUrl,
            ]
        );
    }
}