<?php

namespace App\Mail;

use App\Models\GovernanceMember;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GovernanceRegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public GovernanceMember $member) {}

public function envelope(): Envelope
{
    return new Envelope(
        subject: 'Confirmation de votre inscription / Registration confirmation – Instances de Gouvernance, L’Observatoire Social',
    );
}

    public function content(): Content
    {
        $base = rtrim(config('app.url'), '/');

        return new Content(
            view: 'emails.governance-registration-confirmation',
            with: [
                'member'     => $this->member,
                'profileUrl' => $base . route('governance.public', $this->member->slug, false),
                'photoUrl'   => $base . '/storage/' . ltrim($this->member->photo, '/'),
            ],
        );
    }
}