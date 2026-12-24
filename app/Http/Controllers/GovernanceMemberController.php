<?php

namespace App\Http\Controllers;

use App\Mail\GovernanceRegistrationConfirmation;
use App\Models\GovernanceMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class GovernanceMemberController extends Controller
{
    public function create()
    {
        return Inertia::render('client/Governance/Register');
    }

    public function store(Request $request)
    {
        $languages = ['fr', 'en', 'ar', 'pt', 'sw', 'es', 'zgh', 'other'];
        // Vrai si $value est cochée dans le tableau $field
        $has = fn (string $field, string $value) =>
            in_array($value, (array) $request->input($field, []), true);
        $validated = $request->validate([
            // 1. Instance de gouvernance
            'governance_instance' => [
                'required',
                Rule::in([
                    'Chambre des Sages',
                    'Advisory Board',
                    'Comité thématique continental',
                    'Comité scientifique de l\'IAPS',
                    'Comité de pilotage – Grande Réparation de la Conscience',
                    'Autre / sur invitation',
                ]),
            ],
            'thematic_committee' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(
                    fn () => $request->input('governance_instance') === 'Comité thématique continental'
                ),
            ],
            // 2. Identité
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:governance_members,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:255'],
            'african_region' => [
                'required',
                Rule::in(['Nord', 'Ouest', 'Centre', 'Est', 'Australe', 'Diaspora']),
            ],
            // 3. Profil professionnel
            'organization' => ['required', 'string', 'max:255'],
            'current_position' => ['required', 'string', 'max:255'],
            'professional_title' => ['required', 'string', 'max:255'],
            'personal_capacity' => ['accepted'],
            // 4. Expertise thématique
            'expertise' => ['required', 'array', 'min:1'],
            'expertise.*' => ['string', 'max:255'],
            'expertise_other' => [
                'nullable', 'string', 'max:255',
                Rule::requiredIf(fn () => $has('expertise', 'Autre')),
            ],
            // 5. Compétences
            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => ['string', 'max:255'],
            'skills_other' => [
                'nullable', 'string', 'max:255',
                Rule::requiredIf(fn () => $has('skills', 'Autre')),
            ],
            // 6. Secteurs
            'sectors' => ['required', 'array', 'min:1'],
            'sectors.*' => [
                Rule::in([
                    'Recherche/université',
                    'Administration publique',
                    'Organisation internationale ou africaine',
                    'Société civile',
                    'Secteur privé',
                    'Philanthropie',
                    'Médias',
                    'Autre',
                ]),
            ],
            'sectors_other' => [
                'nullable', 'string', 'max:255',
                Rule::requiredIf(fn () => $has('sectors', 'Autre')),
            ],
            // 7. Biographie et liens
            'biography_fr' => ['required', 'string', 'max:600'],
            'biography_long' => ['nullable', 'string', 'max:3000'],
            'linkedin_url' => ['required', 'url', 'max:2048'],
            'publications_url' => ['nullable', 'url', 'max:2048'],
            // 8. Photo
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            // 9. Langues
            'working_languages' => ['nullable', 'array'],
            'working_languages.*' => [Rule::in($languages)],
            'working_language_other' => [
                'nullable', 'string', 'max:100',
                Rule::requiredIf(fn () => $has('working_languages', 'other')),
            ],
            'preferred_language' => ['nullable', Rule::in($languages)],
            'preferred_language_other' => [
                'nullable', 'string', 'max:100',
                Rule::requiredIf(fn () => $request->input('preferred_language') === 'other'),
            ],
            // 10. Engagement et accessibilité
            'charter_accepted' => ['accepted'],
            'no_conflict_of_interest' => ['accepted'],
            'has_disability' => ['sometimes', 'boolean'],
            'accessibility_needs' => ['nullable', 'string', 'max:2000'],
            // 11. Consentements
            'data_processing_consent' => ['accepted'],
            'publication_consent' => ['sometimes', 'boolean'],
            'communications_consent' => ['sometimes', 'boolean'],
        ], [
            'email.unique' => 'This email is already registered. / Cet email est déjà enregistré.',
            'governance_instance.required' => 'Please select a governance body. / Veuillez sélectionner une instance.',
            'thematic_committee.required' => 'Please select a thematic committee. / Veuillez sélectionner un comité thématique.',
            'personal_capacity.accepted' => 'Please confirm your personal commitment. / Veuillez confirmer votre engagement à titre personnel.',
            'expertise_other.required' => 'Please specify your area of expertise. / Veuillez préciser votre domaine d’expertise.',
            'skills_other.required' => 'Please specify your skill. / Veuillez préciser votre compétence.',
            'sectors_other.required' => 'Please specify your sector. / Veuillez préciser votre secteur.',
            'biography_fr.required' => 'French biography is required. / La biographie française est obligatoire.',
            'biography_fr.max' => 'Maximum 600 characters. / Maximum 600 caractères.',
            'linkedin_url.required' => 'LinkedIn URL is required. / Le lien LinkedIn est obligatoire.',
            'photo.max' => 'The photo must not exceed 10 MB. / La photo ne doit pas dépasser 10 Mo.',
            'working_language_other.required' => 'Please specify the language. / Veuillez préciser la langue.',
            'preferred_language_other.required' => 'Please specify your preferred language. / Veuillez préciser votre langue préférée.',
            'charter_accepted.accepted' => 'You must accept the charter. / Vous devez accepter la charte.',
            'no_conflict_of_interest.accepted' => 'Please confirm the conflict of interest declaration. / Veuillez confirmer la déclaration de conflits d’intérêts.',
            'data_processing_consent.accepted' => 'Data processing consent is required. / Le consentement au traitement des données est obligatoire.',
        ]);
        // Supprimer les doublons
        foreach (['expertise', 'skills', 'sectors'] as $field) {
            $validated[$field] = array_values(array_unique($validated[$field]));
        }
        // Langues facultatives
        $validated['working_languages'] = array_values(
            array_unique($validated['working_languages'] ?? [])
        );
        $validated['preferred_language'] = $validated['preferred_language'] ?? null;
        // Cases à cocher
        foreach ([
            'personal_capacity',
            'charter_accepted',
            'no_conflict_of_interest',
            'has_disability',
            'data_processing_consent',
            'publication_consent',
            'communications_consent',
        ] as $field) {
            $validated[$field] = $request->boolean($field);
        }
        // Champs facultatifs
        foreach ([
            'expertise_other',
            'skills_other',
            'sectors_other',
            'working_language_other',
            'preferred_language_other',
            'biography_long',
            'accessibility_needs',
        ] as $field) {
            $validated[$field] = trim($validated[$field] ?? '') ?: null;
        }
        // Ne rien garder si l'option correspondante n'est plus cochée
        if ($validated['governance_instance'] !== 'Comité thématique continental') {
            $validated['thematic_committee'] = null;
        }
        if (! in_array('Autre', $validated['expertise'], true)) {
            $validated['expertise_other'] = null;
        }
        if (! in_array('Autre', $validated['skills'], true)) {
            $validated['skills_other'] = null;
        }
        if (! in_array('Autre', $validated['sectors'], true)) {
            $validated['sectors_other'] = null;
        }
        if (! in_array('other', $validated['working_languages'], true)) {
            $validated['working_language_other'] = null;
        }
        if ($validated['preferred_language'] !== 'other') {
            $validated['preferred_language_other'] = null;
        }
        if (! $validated['has_disability']) {
            $validated['accessibility_needs'] = null;
        }
        // Compatibilité avec l'ancienne colonne
        $validated['biography'] = $validated['biography_fr'];
        $validated['slug'] = Str::slug($validated['full_name'])
            . '-' . Str::lower(Str::random(6));
        // Photo
        $photoPath = $request->file('photo')->store('governance-members', 'public');
        $validated['photo'] = $photoPath;
        // Enregistrement
        try {
            $member = GovernanceMember::create($validated);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($photoPath);
            Log::error('Governance registration failed', [
                'message' => $e->getMessage(),
            ]);
            return back()->with(
                'error',
                'An error occurred while saving your registration. Please try again.'
            );
        }
        // Email de confirmation
        try {
            Mail::to($member->email)
                ->send(new GovernanceRegistrationConfirmation($member));
        } catch (\Throwable $e) {
            Log::error('Governance mail failed', [
                'member_id' => $member->id,
                'message' => $e->getMessage(),
            ]);
            return back()
                ->with('success', 'Your registration has been saved successfully.')
                ->with('error', 'The confirmation email could not be sent.');
        }
        return back()->with(
            'success',
            'Your registration has been successfully submitted! A confirmation email has been sent.'
        );
    }

    public function success($slug)
    {
        $member = GovernanceMember::where('slug', $slug)
            ->where('publication_consent', true)
            ->firstOrFail();

        return Inertia::render('client/Governance/ShareProfile', [
            'member' => $this->memberPayload($member),
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
            ],
        ]);
    }

public function show(string $slug)
{
    $m = GovernanceMember::where('slug', $slug)->firstOrFail();
    abort_unless($m->publication_consent, 404);

    // Remplace « Autre » / « other » par le texte saisi (ou le retire s'il est vide)
    $withOther = fn ($items, ?string $text, string $key = 'Autre') => collect($items)
        ->map(fn ($item) => $item === $key ? $text : $item)
        ->filter()
        ->unique()
        ->values();

    $preferred = $m->preferred_language === 'other'
        ? $m->preferred_language_other
        : $m->preferred_language;

    return Inertia::render('client/Governance/PublicProfile', [
        'member' => [
            'name' => $m->full_name,
            'title' => $m->professional_title,
            'position' => $m->current_position,
            'organization' => $m->organization,
            'country' => $m->country,
            'region' => $m->african_region,
            'instance' => $m->governance_instance,
            'committee' => $m->thematic_committee,
            'preferred' => $preferred,
            'photo' => $m->photo ? asset('storage/' . $m->photo) : null,
            'url' => url()->current(),
            'bio_fr' => $m->biography_fr ?: $m->biography,
            'bio_long' => $m->biography_long,
            'expertise' => $withOther($m->expertise, $m->expertise_other),
            'skills' => $withOther($m->skills, $m->skills_other),
            'sectors' => $withOther($m->sectors, $m->sectors_other),
            'languages' => $withOther($m->working_languages, $m->working_language_other, 'other'),
            'linkedin' => $m->linkedin_url,
            'publications' => $m->publications_url,
        ],
    ]);
}

    private function memberPayload(GovernanceMember $member): array
    {
        $expertise = collect($member->expertise ?? []);

        if ($member->expertise_other) {
            $expertise = $expertise->merge(
                collect(preg_split('/[,;،\n]+/u', $member->expertise_other))
                    ->map(fn ($e) => trim($e))
                    ->filter()
            );
        }

        return [
            'name' => $member->full_name,
            'title' => $member->professional_title,
            'organization' => $member->organization,
            'position' => $member->current_position,
            'expertise' => $expertise->unique()->values()->all(),
            'skills' => $member->skills ?? [],
            'biography' => $member->biography_fr,
            'biography_en' => $member->biography_en,
            'photo' => asset('storage/' . $member->photo),
            'languages' => $member->working_languages ?? [],
            'url' => route('governance.public', $member->slug),
        ];
    }
}
