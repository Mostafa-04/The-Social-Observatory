<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ObservatoryGroupInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $firstName,
        public bool $isFemale
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Le Maroc Social 2030 devient L’Observatoire Social'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.observatory.group-invitation',
            with: [
                'firstName' => $this->firstName,
                'isFemale' => $this->isFemale,
                'joinUrl' => route('groups.join.create'),
            ]
        );
    }
}
