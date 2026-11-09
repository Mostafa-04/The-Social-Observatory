<?php

namespace App\Http\Controllers;

use App\Jobs\SendGroupMigrationEmail;
use App\Mail\GroupMigrationMail;
use App\Models\GroupRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class GroupMigrationCampaignController extends Controller
{
    /**
     * Lance la campagne. Paramètres optionnels :
     *  - dry_run=1 : affiche seulement les comptages, n'envoie rien
     *  - limit=N   : envoie au maximum N emails (pour un premier lot)
     */
    public function sendCampaign(Request $request)
    {
        $validated = $request->validate([
            'dry_run' => ['nullable', 'boolean'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:5000'],
        ]);

        $groups = config('group_migration.groups');
        $limit = $validated['limit'] ?? null;
        $delay = (int) config('group_migration.delay_seconds', 2);

        if (!empty($validated['dry_run'])) {
            return back()->with('success', $this->dryRunMessage($groups));
        }

        $queuedCount = 0;

        GroupRegistration::query()
            ->where('status', GroupRegistration::STATUS_ACTIVE)
            ->whereIn('group_type', array_keys($groups))
            ->whereNull('migration_email_queued_at')
            ->whereNull('migration_email_sent_at')
            ->chunkById(100, function ($registrations) use (&$queuedCount, $limit, $delay) {

                foreach ($registrations as $registration) {

                    if ($limit !== null && $queuedCount >= $limit) {
                        return false; // arrête le chunking
                    }

                    // Réservation atomique de cette inscription.
                    $claimed = GroupRegistration::query()
                        ->whereKey($registration->id)
                        ->where('status', GroupRegistration::STATUS_ACTIVE)
                        ->whereNull('migration_email_queued_at')
                        ->whereNull('migration_email_sent_at')
                        ->update(['migration_email_queued_at' => now()]);

                    if (!$claimed) {
                        continue;
                    }

                    try {
                        SendGroupMigrationEmail::dispatch($registration->id)
                            ->delay(now()->addSeconds($queuedCount * $delay));

                        $queuedCount++;
                    } catch (\Throwable $exception) {
                        // Permet de réessayer si le dispatch échoue.
                        GroupRegistration::whereKey($registration->id)
                            ->whereNull('migration_email_sent_at')
                            ->update(['migration_email_queued_at' => null]);

                        report($exception);
                    }
                }
            });

        return back()->with(
            'success',
            "{$queuedCount} emails ont été ajoutés à la file d'attente."
        );
    }

    /**
     * Envoie un email de test (synchrone) à une adresse donnée,
     * avec le contenu du groupe choisi. Aucune donnée n'est modifiée.
     */
    public function sendTest(Request $request)
    {
        $groups = config('group_migration.groups');

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'group_type' => ['required', 'in:' . implode(',', array_keys($groups))],
            'gender' => ['nullable', 'string'],
        ]);

        $registration = new GroupRegistration([
            'full_name' => 'Prénom Nom (test)',
            'gender' => $validated['gender'] ?? 'female',
        ]);

        Mail::to($validated['email'])->send(
            new GroupMigrationMail(
                $registration,
                $groups[$validated['group_type']],
                config('app.url') // le bouton du test ne retire personne
            )
        );

        return back()->with('success', "Email de test envoyé à {$validated['email']}.");
    }

    private function dryRunMessage(array $groups): string
    {
        $counts = GroupRegistration::query()
            ->where('status', GroupRegistration::STATUS_ACTIVE)
            ->whereNull('migration_email_sent_at')
            ->selectRaw('group_type, count(*) as total')
            ->groupBy('group_type')
            ->pluck('total', 'group_type');

        $included = $counts->only(array_keys($groups));
        $skipped = $counts->except(array_keys($groups));

        $line = fn ($c) => $c->map(fn ($t, $k) => "{$k}: {$t}")->implode(' | ') ?: 'aucun';

        return "[DRY RUN] À envoyer → " . $line($included) . " || Ignorés (hors campagne) → " . $line($skipped);
    }
}