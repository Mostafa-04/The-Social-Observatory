<?php

namespace App\Mail;

use App\Models\GovernanceMember;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GovernanceMemberVerification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public GovernanceMember $member,
        public string $verifyUrl
    ) {}

    public function build()
    {
        return $this
            ->subject('Confirmez votre inscription / Confirm your registration - The Social Observatory')
            ->view('emails.governance-verification');
    }
}