<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>L'Observatoire Social</title>

    <style>
        body { margin: 0; padding: 0; -webkit-text-size-adjust: 100%; }
        img { border: 0; display: block; }
        a { color: #8E6B22; }

        @media only screen and (max-width: 620px) {
            .container { width: 100% !important; border-radius: 0 !important; }
            .px { padding-left: 24px !important; padding-right: 24px !important; }
            .title { font-size: 22px !important; line-height: 30px !important; }
            .btn { display: block !important; width: 100% !important; box-sizing: border-box; }
        }
    </style>
</head>

<body style="margin:0;padding:0;background:#EFE8DA;">

@php
    $langNames = ['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية', 'es' => 'Español', 'pt' => 'Português'];

    // Domaines d'expertise (sans "Other", + domaines saisis par le membre)
    $expertiseList = collect($member->expertise ?? [])->reject(fn ($e) => $e === 'Other');
    if ($member->expertise_other) {
        $expertiseList = $expertiseList->merge(
            collect(preg_split('/[,;،\n]+/u', $member->expertise_other))->map(fn ($e) => trim($e))->filter()
        );
    }
    $expertiseText = $expertiseList->unique()->implode(' · ');

    // Langues
    $languagesText = collect($member->preferred_languages ?? [])
        ->map(fn ($c) => $c === 'other' ? $member->preferred_language_other : ($langNames[$c] ?? $c))
        ->filter()
        ->implode(' · ');

    $photoUrl = asset('storage/' . $member->photo);
    $u = urlencode($profileUrl);

    $linkedinShare = "https://www.linkedin.com/sharing/share-offsite/?url={$u}";
    $facebookShare = "https://www.facebook.com/sharer/sharer.php?u={$u}";
    $xShare = "https://twitter.com/intent/tweet?url={$u}&text=" . urlencode('Membre des Instances de Gouvernance de The Social Observatory');

    $postFr = "Je suis honoré(e) de rejoindre les Instances de Gouvernance de L’Observatoire Social – The Social Observatory, Think & Do Tank africain dédié à observer, comprendre, anticiper et agir sur les réalités sociales du continent. #TheSocialObservatory #ObservatoireSocial #Gouvernance";
    $postEn = "Proud to join the Governance Bodies of The Social Observatory, an African Think & Do Tank dedicated to observing, understanding, anticipating and acting on the continent’s social realities. #TheSocialObservatory #ObservatoireSocial #Governance";
@endphp

<!-- PREHEADER -->
<div style="display:none;max-height:0;overflow:hidden;font-size:1px;line-height:1px;color:#EFE8DA;opacity:0;">
    Votre inscription aux Instances de Gouvernance de L'Observatoire Social a bien été reçue.
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#EFE8DA" style="background:#EFE8DA;">
<tr>
<td align="center" style="padding:28px 10px 36px;">

    <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0"
           style="width:600px;max-width:600px;background:#FFFDF8;border-radius:10px;overflow:hidden;">

        <!-- HEADER IMAGE -->
        <tr>
            <td style="padding:0;font-size:0;">
                <a href="https://www.the-social-observatory.com/">
                    <img src="https://res.cloudinary.com/bwdrqepk/image/upload/v1792340354/Golden_Moroccan_arch_and_global_panorama.png"
                         width="600" alt="L'Observatoire Social" style="width:100%;max-width:600px;height:auto;">
                </a>
            </td>
        </tr>

        <!-- TITLE -->
        <tr>
            <td class="px" bgcolor="#0E2338" style="background:#0E2338;padding:28px 48px 30px;border-bottom:3px solid #C9A24A;">
                <div class="title" style="font-family:Georgia,serif;font-size:26px;line-height:34px;color:#FFFFFF;">
                    Bienvenue au sein des
                    <span style="color:#C9A24A;font-style:italic;">Instances de Gouvernance</span>
                    de L’Observatoire Social
                </div>
                <div style="font-family:Arial,sans-serif;font-size:13px;letter-spacing:1.5px;color:#E8DFCC;padding-top:10px;">
                    WELCOME TO THE GOVERNANCE BODIES OF THE SOCIAL OBSERVATORY
                </div>
            </td>
        </tr>

        <!-- BODY (FR) -->
        <tr>
            <td class="px" style="padding:40px 48px 8px;">

                <p style="margin:0 0 22px;font-family:Georgia,serif;font-size:17px;line-height:1.7;color:#0E2338;">
                    <strong>Bonjour {{ $member->full_name }},</strong>
                </p>

                <p style="margin:0 0 18px;font-family:Georgia,serif;font-size:16px;line-height:1.7;color:#2A2F36;">
                    Nous avons le plaisir de vous confirmer la bonne réception de votre inscription en tant que membre des
                    <strong style="color:#0E2338;">Instances de Gouvernance</strong> de
                    <strong style="color:#0E2338;">L’Observatoire Social – The Social Observatory</strong>.
                </p>

                <p style="margin:0 0 18px;font-family:Georgia,serif;font-size:16px;line-height:1.7;color:#2A2F36;">
                    Think &amp; Do Tank indépendant, non partisan et apolitique, basé à Casablanca Finance City et opérant à l’échelle du continent africain,
                    l’Observatoire a pour mission d’<strong style="color:#0E2338;">observer</strong>,
                    de <strong style="color:#0E2338;">comprendre</strong>,
                    d’<strong style="color:#0E2338;">anticiper</strong>
                    et d’<strong style="color:#0E2338;">agir</strong>
                    sur les réalités sociales. Votre expertise et votre engagement contribueront directement à porter cette ambition.
                </p>

                <p style="margin:0 0 24px;text-align:center;font-family:Arial,sans-serif;font-size:13px;line-height:1.8;letter-spacing:1.5px;font-weight:bold;color:#8E6B22;">
                    OBSERVER. COMPRENDRE. ANTICIPER. AGIR.
                </p>

                <!-- PROFILE CARD -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 12px;">
                    <tr>
                        <td width="4" bgcolor="#C9A24A"></td>
                        <td bgcolor="#F8F1E2" style="padding:20px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="84" valign="top" style="padding-right:16px;">
                                        <img src="{{ $photoUrl }}" width="84" height="84" alt="{{ $member->full_name }}"
                                             style="width:84px;height:84px;border-radius:50%;object-fit:cover;border:3px solid #FFFFFF;">
                                    </td>
                                    <td valign="middle">
                                        <div style="font-family:Georgia,serif;font-size:19px;font-weight:bold;line-height:1.3;color:#0E2338;">
                                            {{ $member->full_name }}
                                        </div>
                                        <div style="font-family:Arial,sans-serif;font-size:14px;line-height:1.5;color:#8E6B22;padding-top:4px;">
                                            {{ $member->professional_title }}
                                        </div>
                                        <div style="font-family:Arial,sans-serif;font-size:12px;color:#5F6670;padding-top:4px;">
                                            {{ $member->email }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- RECAP -->
                @if($expertiseText !== '' || $languagesText !== '')
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 26px;">
                    @if($expertiseText !== '')
                    <tr>
                        <td style="padding:10px 0;border-bottom:1px solid #E8DFCC;font-family:Arial,sans-serif;font-size:13px;line-height:1.6;color:#5F6670;">
                            <strong style="color:#0E2338;">Domaines d’expertise / Areas of expertise</strong><br>
                            {{ $expertiseText }}
                        </td>
                    </tr>
                    @endif
                    @if($languagesText !== '')
                    <tr>
                        <td style="padding:10px 0;border-bottom:1px solid #E8DFCC;font-family:Arial,sans-serif;font-size:13px;line-height:1.6;color:#5F6670;">
                            <strong style="color:#0E2338;">Langues de communication / Preferred languages</strong><br>
                            {{ $languagesText }}
                        </td>
                    </tr>
                    @endif
                </table>
                @endif

                <!-- NEXT STEPS -->
                <p style="margin:0 0 14px;font-family:Georgia,serif;font-size:19px;line-height:1.4;color:#0E2338;font-weight:bold;">
                    LA SUITE
                </p>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
                    <tr>
                        <td width="34" valign="top" style="padding:0 0 12px;font-family:Georgia,serif;font-size:18px;font-weight:bold;color:#C9A24A;">1</td>
                        <td style="padding:0 0 12px;font-family:Arial,sans-serif;font-size:14px;line-height:1.7;color:#2A2F36;">
                            Notre équipe examine les informations que vous avez transmises.
                        </td>
                    </tr>
                    <tr>
                        <td width="34" valign="top" style="padding:0 0 12px;font-family:Georgia,serif;font-size:18px;font-weight:bold;color:#C9A24A;">2</td>
                        <td style="padding:0 0 12px;font-family:Arial,sans-serif;font-size:14px;line-height:1.7;color:#2A2F36;">
                            Votre visuel de présentation et votre profil sont préparés à partir de votre titre, de votre biographie et de votre photographie.
                        </td>
                    </tr>
                    <tr>
                        <td width="34" valign="top" style="padding:0;font-family:Georgia,serif;font-size:18px;font-weight:bold;color:#C9A24A;">3</td>
                        <td style="padding:0;font-family:Arial,sans-serif;font-size:14px;line-height:1.7;color:#2A2F36;">
                            Nous revenons vers vous dans les meilleurs délais, dans la langue de communication que vous avez indiquée.
                        </td>
                    </tr>
                </table>

                <!-- CTA PROFILE -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 30px;">
                    <tr>
                        <td align="center" bgcolor="#0E2338" style="background:#0E2338;border-radius:5px;">
                            <a href="{{ $profileUrl }}" target="_blank" class="btn"
                               style="display:inline-block;padding:17px 25px;font-family:Arial,sans-serif;font-size:15px;font-weight:bold;line-height:20px;color:#FFFFFF;text-decoration:none;">
                                Consulter mon profil / View my profile
                            </a>
                        </td>
                    </tr>
                </table>

                <!-- SEPARATOR -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 26px;">
                    <tr>
                        <td width="45%" style="border-bottom:1px solid #E8DFCC;">&nbsp;</td>
                        <td width="10%" align="center" style="font-family:Georgia,serif;font-size:14px;color:#C9A24A;">&#9670;</td>
                        <td width="45%" style="border-bottom:1px solid #E8DFCC;">&nbsp;</td>
                    </tr>
                </table>

            </td>
        </tr>

        <!-- SHARE SECTION -->
        <tr>
            <td class="px" style="padding:0 48px 10px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td bgcolor="#F8F1E2" style="background:#F8F1E2;border:1px solid #E8DFCC;border-radius:10px;padding:28px 24px;">

                            <div style="font-family:Arial,sans-serif;font-size:11px;font-weight:bold;letter-spacing:2.5px;text-transform:uppercase;color:#8E6B22;text-align:center;">
                                Faites rayonner votre engagement
                            </div>

                            <p style="margin:14px 0 18px;font-family:Georgia,serif;font-size:15px;line-height:1.7;color:#2A2F36;text-align:center;">
                                Nous vous invitons à annoncer sur <strong style="color:#0E2338;">LinkedIn</strong> et vos réseaux sociaux
                                que vous faites désormais partie des Instances de Gouvernance de L’Observatoire Social.
                                Votre voix donne de la visibilité à notre communauté.
                            </p>

                            <!-- SHARE BUTTONS -->
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto 18px;">
                                <tr>
                                    <td bgcolor="#0A66C2" style="background:#0A66C2;border-radius:5px;">
                                        <a href="{{ $linkedinShare }}" target="_blank"
                                           style="display:inline-block;padding:13px 22px;font-family:Arial,sans-serif;font-size:14px;font-weight:bold;color:#FFFFFF;text-decoration:none;">
                                            Partager sur LinkedIn
                                        </a>
                                    </td>
                                    <td width="8"></td>
                                    <td bgcolor="#1877F2" style="background:#1877F2;border-radius:5px;">
                                        <a href="{{ $facebookShare }}" target="_blank"
                                           style="display:inline-block;padding:13px 18px;font-family:Arial,sans-serif;font-size:14px;font-weight:bold;color:#FFFFFF;text-decoration:none;">
                                            Facebook
                                        </a>
                                    </td>
                                    <td width="8"></td>
                                    <td bgcolor="#111111" style="background:#111111;border-radius:5px;">
                                        <a href="{{ $xShare }}" target="_blank"
                                           style="display:inline-block;padding:13px 18px;font-family:Arial,sans-serif;font-size:14px;font-weight:bold;color:#FFFFFF;text-decoration:none;">
                                            X
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- SUGGESTED POST -->
                            <div style="font-family:Arial,sans-serif;font-size:12px;font-weight:bold;color:#0E2338;padding-bottom:6px;">
                                Suggestion de publication / Suggested post
                            </div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td bgcolor="#FFFFFF" style="background:#FFFFFF;border:1px dashed #C9A24A;border-radius:6px;padding:14px 16px;font-family:Georgia,serif;font-size:14px;line-height:1.7;color:#2A2F36;">
                                        {{ $postFr }}
                                        <br><br>
                                        <span style="color:#5F6670;">{{ $postEn }}</span>
                                        <br><br>
                                        <br><br>
                                        <a href="{{ $profileUrl }}" target="_blank"
                                        style="display:inline-block;background:#0A66C2;border-radius:5px;padding:12px 22px;font-family:Arial,sans-serif;font-size:14px;font-weight:bold;color:#FFFFFF;text-decoration:none;">
                                            عرض ملفي / Voir mon profil
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:14px 0 0;font-family:Arial,sans-serif;font-size:12px;line-height:1.7;color:#5F6670;text-align:center;">
                                Pensez à identifier la page
                                <a href="https://www.linkedin.com/company/thesocialobservatory/" style="color:#0A66C2;font-weight:bold;">The Social Observatory</a>
                                sur LinkedIn et
                                <a href="https://www.instagram.com/thesocialobservatory/" style="color:#C13584;font-weight:bold;">@thesocialobservatory</a>
                                sur Instagram (Instagram ne propose pas de lien de partage : copiez simplement le texte ci-dessus).
                            </p>

                        </td>
                    </tr>
                </table>

            </td>
        </tr>

        <!-- ENGLISH VERSION -->
        <tr>
            <td class="px" style="padding:34px 48px 10px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 22px;">
                    <tr>
                        <td width="45%" style="border-bottom:1px solid #E8DFCC;">&nbsp;</td>
                        <td width="10%" align="center" style="font-family:Arial,sans-serif;font-size:11px;font-weight:bold;letter-spacing:2px;color:#C9A24A;">EN</td>
                        <td width="45%" style="border-bottom:1px solid #E8DFCC;">&nbsp;</td>
                    </tr>
                </table>

                <p style="margin:0 0 16px;font-family:Georgia,serif;font-size:17px;line-height:1.7;color:#0E2338;">
                    <strong>Hello {{ $member->full_name }},</strong>
                </p>

                <p style="margin:0 0 16px;font-family:Georgia,serif;font-size:15px;line-height:1.7;color:#2A2F36;">
                    We are pleased to confirm that your registration as a member of the
                    <strong style="color:#0E2338;">Governance Bodies</strong> of
                    <strong style="color:#0E2338;">The Social Observatory</strong> has been received.
                </p>

                <p style="margin:0 0 16px;font-family:Georgia,serif;font-size:15px;line-height:1.7;color:#2A2F36;">
                    Our team will review the information you submitted and prepare your presentation visual and profile.
                    We will get back to you shortly, in your preferred language of communication.
                </p>

                <p style="margin:0 0 8px;font-family:Georgia,serif;font-size:15px;line-height:1.7;color:#2A2F36;">
                    We also invite you to announce on <strong style="color:#0E2338;">LinkedIn</strong> and your social networks
                    that you are now part of the Governance Bodies of The Social Observatory, using the buttons and the suggested post above.
                </p>

            </td>
        </tr>

        <!-- CLOSING -->
        <tr>
            <td class="px" style="padding:20px 48px 24px;">
                <p style="margin:0 0 18px;font-family:Georgia,serif;font-size:16px;line-height:1.7;color:#2A2F36;">
                    Nous vous remercions pour votre confiance et votre engagement.
                    <span style="color:#5F6670;">Thank you for your trust and commitment.</span>
                </p>

                <p style="margin:0;font-family:Georgia,serif;font-size:16px;line-height:1.7;color:#2A2F36;font-style:italic;">
                    Chaleureusement,
                </p>
                <div style="font-family:Arial,sans-serif;font-size:13px;line-height:1.5;color:#8E6B22;padding-top:5px;">
                    L’équipe de L’Observatoire Social
                </div>
            </td>
        </tr>

        <!-- SIGNATURE IMAGE -->
        <tr>
            <td style="padding:0;font-size:0;">
                <img src="https://i.postimg.cc/B6jFhSPx/signature-oumaima-mhijir-design-(2).png"
                     width="600" alt="Oumaima Mhijir - Présidente Fondatrice"
                     style="width:100%;max-width:600px;height:auto;">
            </td>
        </tr>

        <!-- FOOTER -->
        <tr>
            <td class="px" bgcolor="#0E2338" align="center" style="background:#0E2338;padding:18px 24px;">
                <div style="font-family:Arial,sans-serif;font-size:12px;line-height:18px;color:#FFFFFF;">
                    <a href="https://www.the-social-observatory.com/" style="color:#C9A24A;text-decoration:none;font-weight:bold;">
                        the-social-observatory.com
                    </a>
                    &nbsp; · &nbsp; Casablanca Finance City
                </div>
            </td>
        </tr>

    </table>

</td>
</tr>
</table>

</body>
</html>