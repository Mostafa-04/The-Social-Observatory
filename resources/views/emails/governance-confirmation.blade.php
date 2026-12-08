<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmation</title>
</head>
<body style="margin:0;padding:0;background:#f1f4f4;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f4f4;padding:30px 12px;">
<tr><td align="center">

  <table role="presentation" width="600" cellpadding="0" cellspacing="0"
         style="max-width:600px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;">

    <tr>
      <td style="background:#174f4b;padding:0;">
        <img src="{{ asset('images/governance-banner.jpg') }}" alt="The Social Observatory"
             width="600" style="display:block;width:100%;height:auto;border:0;">
      </td>
    </tr>

    <tr>
      <td style="padding:36px 40px 10px;">
        <h1 style="margin:0 0 6px;font-size:22px;color:#174f4b;">Inscription bien reçue ✓</h1>
        <p style="margin:0;font-size:14px;color:#6b7280;">Registration successfully received</p>
      </td>
    </tr>

    <tr>
      <td style="padding:10px 40px;font-size:15px;line-height:1.7;">
        <p>Bonjour <strong>{{ $member->full_name }}</strong>,</p>
        <p>Merci d’avoir renseigné vos informations de présentation en tant que membre des
           Instances de Gouvernance de l’Observatoire Social. Votre profil est maintenant en ligne.</p>
        <p style="color:#6b7280;">Dear {{ $member->full_name }}, thank you for completing the form.
           Your profile is now online.</p>
      </td>
    </tr>

    <tr>
      <td align="center" style="padding:20px 40px 10px;">
        <a href="{{ route('governance.public', $member->slug) }}"
           style="display:inline-block;background:#bf5429;color:#ffffff;text-decoration:none;
                  font-weight:bold;font-size:15px;padding:14px 32px;border-radius:8px;">
          Voir mon profil / View my profile
        </a>
      </td>
    </tr>

    <tr>
      <td style="padding:10px 40px 0;font-size:13px;color:#6b7280;line-height:1.6;" align="center">
        Partagez-le sur LinkedIn, Facebook, X et Instagram depuis la page de votre profil.<br>
        Share it on LinkedIn, Facebook, X and Instagram from your profile page.
      </td>
    </tr>

    <tr>
      <td style="padding:30px 40px;">
        <hr style="border:0;border-top:1px solid #eee;margin:0 0 20px;">
        <p style="margin:0;font-size:14px;">Cordialement / Best regards,<br>
           <strong style="color:#174f4b;">L’équipe The Social Observatory</strong></p>
        <p style="margin:14px 0 0;font-size:12px;color:#9ca3af;">Think. Observe. Anticipate. Act.</p>
      </td>
    </tr>
  </table>

</td></tr>
</table>
</body>
</html>