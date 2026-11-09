<?php

namespace App\Http\Controllers;

use App\Models\GroupRegistration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class GroupRegistrationWithdrawalController extends Controller
{
    // GET (lien signé de l'email) : affiche seulement la page de confirmation.
    // Aucun changement d'état ici, donc les scanners d'emails ne peuvent rien retirer.
    public function confirm(GroupRegistration $registration)
    {
        if ($registration->status === GroupRegistration::STATUS_DECLINED) {
            return view('group-registrations.withdrawn');
        }

        $withdrawUrl = URL::temporarySignedRoute(
            'group-registrations.withdraw',
            now()->addMinutes(30),
            ['registration' => $registration->id]
        );

        return view('group-registrations.confirm-withdrawal', [
            'registration' => $registration,
            'withdrawUrl' => $withdrawUrl,
        ]);
    }

    // POST (lien signé, bouton « Oui, je confirme mon retrait »).
    public function withdraw(GroupRegistration $registration)
    {
        DB::transaction(function () use ($registration) {
            $registration = GroupRegistration::query()
                ->whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status === GroupRegistration::STATUS_ACTIVE) {
                $registration->update([
                    'status' => GroupRegistration::STATUS_DECLINED,
                    'declined_at' => now(),
                ]);
            }
        });

        return view('group-registrations.withdrawn');
    }
}