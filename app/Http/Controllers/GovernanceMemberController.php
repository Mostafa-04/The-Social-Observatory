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
        'full_name'          => ['required', 'string', 'max:255'],
        'email'              => ['required', 'email', 'max:255', 'unique:governance_members,email'],
        'professional_title' => ['required', 'string', 'max:255'],
        'expertise'          => ['nullable', 'array'],
        'expertise.*'        => ['string', 'max:255'],
        'expertise_other'    => [
            'nullable', 'string', 'max:255',
            Rule::requiredIf(fn () => in_array('Other', $request->input('expertise', []))),
        ],
        'biography'              => ['required', 'string', 'max:3000'],
        'photo'                  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        'preferred_languages'    => ['required', 'array', 'min:1'],
        'preferred_languages.*'  => ['in:fr,en,ar,es,pt,other'],
        'preferred_language_other' => [
            'nullable', 'string', 'max:100',
            Rule::requiredIf(fn () => in_array('other', $request->input('preferred_languages', []))),
        ],
        'publication_consent' => ['accepted'],
    ], [
        'email.unique'                     => 'This email is already registered. / Cet email est déjà enregistré.',
        'expertise_other.required'         => 'Please specify your other areas of expertise. / Veuillez préciser vos autres domaines.',
        'preferred_languages.required'     => 'Please select at least one language. / Veuillez choisir au moins une langue.',
        'preferred_languages.min'          => 'Please select at least one language. / Veuillez choisir au moins une langue.',
        'preferred_language_other.required'=> 'Please specify the other language. / Veuillez préciser l’autre langue.',
        'photo.max'                        => 'The photo must not exceed 10 MB. / La photo ne doit pas dépasser 10 Mo.',
        'publication_consent.accepted'     => 'You must accept the publication consent. / Vous devez accepter le consentement.',
    ]);

    $expertise      = $validated['expertise'] ?? [];
    $expertiseOther = in_array('Other', $expertise) ? trim($validated['expertise_other'] ?? '') : null;
    $languages      = array_values(array_unique($validated['preferred_languages']));
    $languageOther  = in_array('other', $languages) ? trim($validated['preferred_language_other'] ?? '') : null;

    $photoPath = $request->file('photo')->store('governance-members', 'public');

    // 1) Save
    try {
        $member = GovernanceMember::create([
            ...$validated,
            'expertise'                => $expertise,
            'expertise_other'          => $expertiseOther ?: null,
            'preferred_languages'      => $languages,
            'preferred_language_other' => $languageOther ?: null,
            'photo'                    => $photoPath,
            'publication_consent'      => true,
            'slug'                     => Str::slug($validated['full_name']) . '-' . Str::lower(Str::random(6)),
        ]);
    } catch (\Throwable $e) {
        Storage::disk('public')->delete($photoPath);
        Log::error('Governance registration failed: ' . $e->getMessage());

        return back()->with(
            'error',
            'An error occurred while saving your registration. Please try again. / Une erreur est survenue lors de l’enregistrement. Veuillez réessayer.'
        );
    }

    // 2) Email (فشله لا يلغي التسجيل)
    try {
        Mail::to($member->email)->send(new GovernanceRegistrationConfirmation($member));
    } catch (\Throwable $e) {
        Log::error('Governance mail failed: ' . $e->getMessage(), ['member_id' => $member->id]);

        return back()
            ->with('success', 'Your registration has been saved! / Votre inscription a bien été enregistrée !')
            ->with('error', 'The confirmation email could not be sent. / L’email de confirmation n’a pas pu être envoyé.');
    }

    return back()->with(
        'success',
        'Your registration has been successfully submitted! A confirmation email has been sent. / Votre inscription a été enregistrée ! Un email de confirmation vous a été envoyé.'
    );
}

    public function success($slug)
    {
        $member = GovernanceMember::where('slug', $slug)
            ->where('publication_consent', true)
            ->firstOrFail();

        return Inertia::render('client/Governance/ShareProfile', [
            'member' => $this->memberPayload($member),
            'flash'  => [
                'success' => session('success'),
                'error'   => session('error'),
            ],
        ]);
    }

    public function show($slug)
    {
        $member = GovernanceMember::where('slug', $slug)
            ->where('publication_consent', true)
            ->firstOrFail();

        return Inertia::render('client/Governance/PublicProfile', [
            'member' => $this->memberPayload($member),
        ]);
    }

private function memberPayload(GovernanceMember $member): array
{
    // نزيل "Other" ونضيف المجالات التي كتبها المستخدم كعناصر مستقلة
    $expertise = collect($member->expertise ?? [])
        ->reject(fn ($e) => $e === 'Other');

    if ($member->expertise_other) {
        $expertise = $expertise->merge(
            collect(preg_split('/[,;،\n]+/u', $member->expertise_other))
                ->map(fn ($e) => trim($e))
                ->filter()
        );
    }

    return [
        'name'           => $member->full_name,
        'title'          => $member->professional_title,
        'expertise'      => $expertise->unique()->values()->all(),
        'biography'      => $member->biography,
        'photo'          => asset('storage/' . $member->photo),
        'languages'      => $member->preferred_languages ?? [],
        'language_other' => $member->preferred_language_other,
        'url'            => route('governance.public', $member->slug),
    ];
}
}