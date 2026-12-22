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
        $validated = $request->validate([

            // 1. Governance instance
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

            // 2. Identity
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:governance_members,email',
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:255'],

            'african_region' => [
                'required',
                Rule::in([
                    'Nord',
                    'Ouest',
                    'Centre',
                    'Est',
                    'Australe',
                    'Diaspora',
                ]),
            ],

            // 3. Professional profile
            'organization' => ['required', 'string', 'max:255'],
            'current_position' => ['required', 'string', 'max:255'],
            'professional_title' => ['required', 'string', 'max:255'],
            'personal_capacity' => ['accepted'],

            // 4. Thematic expertise
            'expertise' => ['required', 'array', 'min:1'],
            'expertise.*' => ['string', 'max:255'],

            'expertise_other' => ['nullable', 'string', 'max:255'],

            // 5. Skills
            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => ['string', 'max:255'],
            'skills_other' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(
                    fn () => in_array('Autre', $request->input('skills', []))
                ),
            ],

            // 6. Sectors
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
                ]),
            ],

            // 7. Biography and links
            'biography_fr' => ['required', 'string', 'max:600'],
            'biography_en' => ['nullable', 'string', 'max:600'],
            'biography_long' => ['nullable', 'string', 'max:3000'],

            'linkedin_url' => ['required', 'url', 'max:2048'],
            'publications_url' => ['nullable', 'url', 'max:2048'],

            // 8. Photo
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            // 9. Languages and availability
            'working_languages' => ['required', 'array', 'min:1'],
            'working_languages.*' => [
                Rule::in(['fr', 'en', 'ar', 'pt', 'sw', 'es', 'other']),
            ],

            'preferred_language' => [
                'required',
                Rule::in(['fr', 'en', 'ar', 'pt', 'sw', 'es', 'other']),
            ],

            'availability' => [
                'required',
                Rule::in([
                    '1 réunion/an',
                    '4 réunions/an',
                    '6 réunions/an',
                ]),
            ],

            // 10. Engagement
            'charter_accepted' => ['accepted'],
            'conflict_of_interest' => ['required', 'string', 'max:5000'],
            'accessibility_needs' => ['nullable', 'string', 'max:2000'],
            'invited_by' => ['nullable', 'string', 'max:255'],

            // 11. Consent
            'data_processing_consent' => ['accepted'],
            'publication_consent' => ['sometimes', 'boolean'],
            'communications_consent' => ['sometimes', 'boolean'],

        ], [

            'email.unique' => 'This email is already registered. / Cet email est déjà enregistré.',

            'governance_instance.required' => 'Please select a governance body. / Veuillez sélectionner une instance.',

            'thematic_committee.required' => 'Please select a thematic committee. / Veuillez sélectionner un comité thématique.',

            'personal_capacity.accepted' => 'Please confirm your personal commitment. / Veuillez confirmer votre engagement à titre personnel.',

            'biography_fr.required' => 'French biography is required. / La biographie française est obligatoire.',

            'biography_fr.max' => 'Maximum 600 characters. / Maximum 600 caractères.',

            'linkedin_url.required' => 'LinkedIn URL is required. / Le lien LinkedIn est obligatoire.',

            'photo.max' => 'The photo must not exceed 10 MB. / La photo ne doit pas dépasser 10 Mo.',

            'charter_accepted.accepted' => 'You must accept the charter. / Vous devez accepter la charte.',

            'conflict_of_interest.required' => 'Please declare conflicts of interest or write Aucun. / Veuillez déclarer vos conflits d’intérêts ou écrire Aucun.',

            'data_processing_consent.accepted' => 'Data processing consent is required. / Le consentement au traitement des données est obligatoire.',
        ]);

        // Normalize arrays
        $validated['expertise'] = array_values(array_unique($validated['expertise']));
        $validated['skills'] = array_values(array_unique($validated['skills']));
        $validated['sectors'] = array_values(array_unique($validated['sectors']));
        $validated['working_languages'] = array_values(
            array_unique($validated['working_languages'])
        );

        // Optional checkboxes
        $validated['personal_capacity'] = $request->boolean('personal_capacity');
        $validated['charter_accepted'] = $request->boolean('charter_accepted');
        $validated['data_processing_consent'] = $request->boolean('data_processing_consent');
        $validated['publication_consent'] = $request->boolean('publication_consent');
        $validated['communications_consent'] = $request->boolean('communications_consent');

        // Remove thematic committee when not applicable
        if ($validated['governance_instance'] !== 'Comité thématique continental') {
            $validated['thematic_committee'] = null;
        }

        // Normalize optional fields
        $validated['expertise_other'] = trim($validated['expertise_other'] ?? '') ?: null;
        $validated['skills_other'] = trim($validated['skills_other'] ?? '') ?: null;
        // Keep compatibility with the old database column
        $validated['biography'] = $validated['biography_fr'];
        $validated['biography_en'] = trim($validated['biography_en'] ?? '') ?: null;
        $validated['biography_long'] = trim($validated['biography_long'] ?? '') ?: null;
        $validated['accessibility_needs'] = trim($validated['accessibility_needs'] ?? '') ?: null;
        $validated['invited_by'] = trim($validated['invited_by'] ?? '') ?: null;

        $validated['slug'] = Str::slug($validated['full_name'])
            . '-' . Str::lower(Str::random(6));

        // Store photo
        $photoPath = $request->file('photo')->store(
            'governance-members',
            'public'
        );

        $validated['photo'] = $photoPath;

        // Save registration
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

        // Send confirmation email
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

        // يعوض «Autre» بالنص الذي كتبه العضو
        $skills = collect($m->skills)
            ->map(fn ($s) => $s === 'Autre' ? $m->skills_other : $s)
            ->filter()->values();

        $expertise = collect($m->expertise)
            ->push($m->expertise_other)
            ->filter()->unique()->values();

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
                'availability' => $m->availability,
                'preferred' => $m->preferred_language,
                'photo' => $m->photo ? asset('storage/' . $m->photo) : null,
                'url' => url()->current(),
                'bio_fr' => $m->biography_fr ?: $m->biography,
                'bio_en' => $m->biography_en,
                'bio_long' => $m->biography_long,
                'expertise' => $expertise,
                'skills' => $skills,
                'sectors' => $m->sectors ?? [],
                'languages' => $m->working_languages ?? [],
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
