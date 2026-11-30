<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendObservatoryInvitationJob;
use App\Models\GroupRegistration;
use App\Models\ObservatoryContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ObservatoryInvitationController extends Controller
{
      public function send(): RedirectResponse
      {
            // Get existing registrations

          $registrations = GroupRegistration::query()
              ->get(['email', 'phone']);

          $registeredEmails = $registrations
              ->pluck('email')
              ->filter()
              ->map(fn ($email) => $this->normalizeEmail($email))
              ->flip();

          $registeredPhones = $registrations
              ->pluck('phone')
              ->filter()
              ->map(fn ($phone) => $this->normalizePhone($phone))
              ->filter()
              ->flip();

          $queued = 0;

            //Retrieve contacts in batches

          ObservatoryContact::query()
              ->whereNotNull('email')
              ->where('email', '!=', '')
              ->whereNull('invitation_sent_at')
              ->whereNull('invitation_queued_at')
              ->orderBy('id')
              ->chunkById(100, function ($contacts) use (
                  $registeredEmails,
                  $registeredPhones,
                  &$queued
              ) {
                  foreach ($contacts as $contact) {

                      $email = $this->normalizeEmail($contact->email);
                      $phone = $this->normalizePhone($contact->phone);

                      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                          continue;
                      }

                        //Skip duplicate registration by email OR phone

                      if (
                          $registeredEmails->has($email)
                          ||
                          (
                              $phone !== ''
                              && $registeredPhones->has($phone)
                          )
                      ) {
                          continue;
                      }

                        //Reserve contact to avoid duplicate dispatch

                      $reserved = DB::table('observatory_contacts')
                          ->where('id', $contact->id)
                          ->whereNull('invitation_sent_at')
                          ->whereNull('invitation_queued_at')
                          ->update([
                              'invitation_queued_at' => now(),
                              'invitation_failed_at' => null,
                          ]);

                      if (!$reserved) {
                          continue;
                      }

                      SendObservatoryInvitationJob::dispatch($contact->id)
                          ->onQueue('emails');

                      $queued++;
                  }
              });

          return back()->with(
              'success',
              "{$queued} invitation(s) ajoutée(s) à la file d'envoi."
          );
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
