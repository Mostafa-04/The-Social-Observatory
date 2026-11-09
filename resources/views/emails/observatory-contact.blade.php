{{-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $subjectText }}</title>
</head>

<body style="
    margin:0;
    padding:0;
    background-color:#f4f6f5;
    font-family:Arial, Helvetica, sans-serif;
    color:#1f2d2d;
    -webkit-text-size-adjust:100%;
">

<!-- Preheader -->
<div style="
    display:none;
    max-height:0;
    overflow:hidden;
    opacity:0;
    color:transparent;
">
    {{ $subjectText }}
</div>


<table
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="background-color:#f4f6f5;padding:40px 15px;"
>
    <tr>
        <td align="center">

            <!-- Main Container -->
            <table
                width="900"
                cellpadding="0"
                cellspacing="0"
                border="0"
                style="
                    max-width:900px;
                    width:100%;
                    background:#ffffff;
                    border-radius:16px;
                    overflow:hidden;
                    border:1px solid #e1e5e3;
                "
            >

                <!-- ========================= -->
                <!-- HEADER -->
                <!-- ========================= -->

                <tr>
                    <td
                        align="center"
                        style="
                            background:#1f2d2d;
                            padding:32px 20px;
                        "
                    >

                        <img
                            src="{{ asset('/logo.png') }}"
                            alt="The Social Observatory"
                            width="110"
                            style="
                                display:block;
                                width:110px;
                                max-width:110px;
                                height:auto;
                                margin:0 auto 18px;
                                border-radius:10px;
                            "
                        >

                        <div style="
                            font-size:23px;
                            font-weight:bold;
                            color:#ffffff;
                        ">
                            The Social Observatory
                        </div>

                        <div style="
                            margin-top:8px;
                            font-size:13px;
                            color:#cbd3d1;
                        ">
                            Think. Observe. Anticipate. Act.
                        </div>

                    </td>
                </tr>


                <!-- ========================= -->
                <!-- ORANGE LINE -->
                <!-- ========================= -->

                <tr>
                    <td style="
                        height:4px;
                        background:#bf5429;
                        font-size:0;
                        line-height:0;
                    ">
                        &nbsp;
                    </td>
                </tr>


                <!-- ========================= -->
                <!-- CONTENT -->
                <!-- ========================= -->

                <tr>
                    <td style="padding:40px 38px;">

                        <!-- Label -->
                        <div style="
                            font-size:13px;
                            color:#bf5429;
                            font-weight:bold;
                            text-transform:uppercase;
                            letter-spacing:1px;
                            margin-bottom:10px;
                        ">
                            The Social Observatory
                        </div>


                        <!-- Greeting -->
                        <p style="
                            margin:0 0 18px;
                            font-size:15px;
                            line-height:1.8;
                            color:#4f5b59;
                        ">
                            Bonjour
                            <strong style="color:#1f2d2d;">
                                {{ $contact->name }}
                            </strong>,
                        </p>


                        <!-- Message -->
                        <div style="
                            margin:0;
                            font-size:15px;
                            line-height:1.8;
                            color:#4f5b59;
                        ">
                            {!! $safeMessage !!}
                        </div>


                        <!-- Optional CTA -->
                        @if(isset($actionUrl) && $actionUrl)

                            <table
                                width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                border="0"
                                style="margin:30px 0 10px;"
                            >
                                <tr>
                                    <td align="left">

                                        <a
                                            href="{{ $actionUrl }}"
                                            style="
                                                display:inline-block;
                                                background:#bf5429;
                                                color:#ffffff;
                                                text-decoration:none;
                                                font-size:14px;
                                                font-weight:bold;
                                                padding:13px 24px;
                                                border-radius:8px;
                                            "
                                        >
                                            Découvrir davantage
                                        </a>

                                    </td>
                                </tr>
                            </table>

                        @endif


                        <!-- Closing -->
                        <p style="
                            margin:30px 0 0;
                            font-size:15px;
                            line-height:1.8;
                            color:#4f5b59;
                        ">
                            Cordialement,<br>

                            <strong style="color:#1f2d2d;">
                                L’équipe de l’Observatoire social
                            </strong>
                        </p>

                    </td>
                </tr>


                <!-- ========================= -->
                <!-- FOOTER -->
                <!-- ========================= -->

                <tr>
                    <td
                        align="center"
                        style="
                            background:#1f2d2d;
                            padding:25px 20px;
                        "
                    >

                        <div style="
                            font-size:13px;
                            color:#ffffff;
                            font-weight:bold;
                        ">
                            The Social Observatory
                        </div>

                        <div style="
                            margin-top:7px;
                            font-size:12px;
                            line-height:1.6;
                            color:#bfc8c6;
                        ">
                            Depuis Casablanca, pour une meilleure compréhension
                            du progrès social en Afrique.
                        </div>

                        <div style="
                            margin-top:15px;
                            font-size:11px;
                            color:#8f9a97;
                        ">
                            Think. Observe. Anticipate. Act.
                        </div>

                    </td>
                </tr>


            </table>

        </td>
    </tr>
</table>

</body>
</html> --}}
<!DOCTYPE html>
<html lang="fr" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<title>{{ $subjectText }}</title>
<style>
  body{margin:0;padding:0;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;}
  img{border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;}
  a{color:#8E6B22;}
  /* Styles appliqués au contenu HTML venant de l'éditeur (ReactQuill) */
  .message p{margin:0 0 18px 0;font-family:Georgia,'Times New Roman',Times,serif;font-size:16px;line-height:1.7;color:#2A2F36;}
  .message ul,.message ol{margin:0 0 18px 0;padding-left:22px;font-family:Georgia,'Times New Roman',Times,serif;font-size:16px;line-height:1.7;color:#2A2F36;}
  .message li{margin-bottom:6px;}
  .message strong{color:#0E2338;}
  .message h1,.message h2,.message h3{font-family:Georgia,'Times New Roman',Times,serif;color:#0E2338;margin:0 0 14px 0;line-height:1.3;}
  .message a{color:#8E6B22;}
  @media only screen and (max-width:620px){
    .container{width:100%!important;border-radius:0!important;}
    .px{padding-left:24px!important;padding-right:24px!important;}
    .title{font-size:22px!important;line-height:30px!important;}
    .btn-col{display:block!important;width:100%!important;}
  }
</style>
</head>
<body style="margin:0;padding:0;background:#EFE8DA;">

<!-- Preheader (hidden) -->
<div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:#EFE8DA;opacity:0;">{{ $subjectText }}&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;&#847;&zwnj;&nbsp;</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#EFE8DA" style="background:#EFE8DA;">
<tr><td align="center" style="padding:28px 10px 36px 10px;">

  <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background:#FFFDF8;border-radius:10px;overflow:hidden;box-shadow:0 2px 14px rgba(14,35,56,.08);">

    <!-- HEADER IMAGE -->
    <tr><td style="padding:0;font-size:0;line-height:0;">
      <a href="https://www.the-social-observatory.com/" target="_blank"><img src="https://res.cloudinary.com/bwdrqepk/image/upload/v1792340354/Golden_Moroccan_arch_and_global_panorama.png" width="600" alt="L’Observatoire Social - The Social Observatory" style="display:block;width:100%;max-width:600px;height:auto;border:0;"></a>
    </td></tr>

    <!-- TITLE BAND -->
    <tr><td class="px" bgcolor="#0E2338" style="background:#0E2338;padding:28px 48px 30px 48px;border-bottom:3px solid #C9A24A;">
      <div class="title" style="font-family:Georgia,'Times New Roman',Times,serif;font-size:26px;line-height:34px;color:#FFFFFF;">{{ $subjectText }}</div>
    </td></tr>

    <!-- BODY -->
    <tr><td class="px" style="padding:40px 48px 8px 48px;">

      <!-- Greeting -->
      <p style="margin:0 0 22px 0;font-family:Georgia,'Times New Roman',Times,serif;font-size:16px;line-height:1.7;color:#2A2F36;">
        Bonjour <strong style="color:#0E2338;font-size:17px;">{{ $contact->name }}</strong>,
      </p>

      <!-- Message -->
      <div class="message" style="font-family:Georgia,'Times New Roman',Times,serif;font-size:16px;line-height:1.7;color:#2A2F36;">
        {!! $safeMessage !!}
      </div>

      <!-- Separator -->
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:8px 0 26px 0;">
        <tr>
          <td width="45%" style="border-bottom:1px solid #E8DFCC;font-size:0;line-height:0;">&nbsp;</td>
          <td width="10%" align="center" style="font-family:Georgia,'Times New Roman',Times,serif;font-size:14px;line-height:14px;color:#C9A24A;padding:0 8px;">&#9670;</td>
          <td width="45%" style="border-bottom:1px solid #E8DFCC;font-size:0;line-height:0;">&nbsp;</td>
        </tr>
      </table>

      <!-- Optional CTA -->
      @if(isset($actionUrl) && $actionUrl)
      <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 30px 0;">
        <tr>
          <td align="center" bgcolor="#0E2338" style="background:#0E2338;border-radius:999px;">
            <a href="{{ $actionUrl }}" target="_blank" style="display:inline-block;padding:13px 26px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:14px;font-weight:700;line-height:18px;color:#FFFFFF;text-decoration:none;border-radius:999px;">
              Découvrir davantage <span style="color:#C9A24A;padding-left:6px;">&rarr;</span>
            </a>
          </td>
        </tr>
      </table>
      @endif

    </td></tr>

    <!-- FOLLOW US -->
    <tr><td class="px" style="padding:6px 48px 6px 48px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr><td align="center" bgcolor="#F8F1E2" style="background:#F8F1E2;border:1px solid #E8DFCC;border-radius:10px;padding:26px 20px 20px 20px;">
          <div style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#8E6B22;">Suivez l’Observatoire</div>
          <p style="margin:10px 0 16px 0;font-family:Georgia,'Times New Roman',Times,serif;font-size:15px;line-height:1.65;color:#2A2F36;">Nous vous invitons à découvrir L’Observatoire Social et à suivre son actualité, alors que de nouveaux projets et rendez-vous se préparent.</p>

          <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto;">
            <tr>
              <!-- Site web -->
              <td class="btn-col" align="center" valign="middle" style="padding:6px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;">
                  <tr><td align="center" bgcolor="#0E2338" style="background:#0E2338;border-radius:999px;">
                    <a href="https://www.the-social-observatory.com/" target="_blank" style="display:inline-block;padding:12px 20px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:14px;font-weight:700;line-height:18px;color:#FFFFFF;text-decoration:none;border-radius:999px;white-space:nowrap;">
                      <img src="https://img.icons8.com/ios-filled/50/FFFFFF/globe.png" width="18" height="18" alt="" style="display:inline-block;vertical-align:middle;border:0;outline:none;width:18px;height:18px;margin:-2px 8px 0 0;">Site web
                    </a>
                  </td></tr>
                </table>
              </td>
              <!-- LinkedIn -->
              <td class="btn-col" align="center" valign="middle" style="padding:6px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;">
                  <tr><td align="center" bgcolor="#0A66C2" style="background:#0A66C2;border-radius:999px;">
                    <a href="https://www.linkedin.com/company/thesocialobservatory/" target="_blank" style="display:inline-block;padding:12px 20px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:14px;font-weight:700;line-height:18px;color:#FFFFFF;text-decoration:none;border-radius:999px;white-space:nowrap;">
                      <img src="https://img.icons8.com/ios-filled/50/FFFFFF/linkedin.png" width="18" height="18" alt="" style="display:inline-block;vertical-align:middle;border:0;outline:none;width:18px;height:18px;margin:-2px 8px 0 0;">LinkedIn
                    </a>
                  </td></tr>
                </table>
              </td>
              <!-- Instagram -->
              <td class="btn-col" align="center" valign="middle" style="padding:6px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;">
                  <tr><td align="center" bgcolor="#C13584" style="background:#C13584;background-image:linear-gradient(45deg,#F58529 0%,#DD2A7B 50%,#8134AF 100%);border-radius:999px;">
                    <a href="https://www.instagram.com/thesocialobservatory/" target="_blank" style="display:inline-block;padding:12px 20px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:14px;font-weight:700;line-height:18px;color:#FFFFFF;text-decoration:none;border-radius:999px;white-space:nowrap;">
                      <img src="https://img.icons8.com/ios-filled/50/FFFFFF/instagram-new.png" width="18" height="18" alt="" style="display:inline-block;vertical-align:middle;border:0;outline:none;width:18px;height:18px;margin:-2px 8px 0 0;">Instagram
                    </a>
                  </td></tr>
                </table>
              </td>
            </tr>
          </table>
        </td></tr>
      </table>
    </td></tr>

    <!-- CLOSING -->
    <tr><td class="px" style="padding:30px 48px 28px 48px;">
      <p style="margin:0;font-family:Georgia,'Times New Roman',Times,serif;font-size:16px;line-height:1.6;font-style:italic;color:#2A2F36;">Cordialement,</p>
      <div style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:13px;line-height:1.5;color:#8E6B22;letter-spacing:.3px;padding-top:4px;">L’équipe de l’Observatoire Social</div>
    </td></tr>

<!-- FOOTER / SIGNATURE IMAGE -->
<tr>
  <td align="center" bgcolor="#FFFDF8" style="padding:22px 0 0 0;background:#FFFDF8;">
    <a href="https://www.the-social-observatory.com/" target="_blank">
      <img src="https://res.cloudinary.com/bwdrqepk/image/upload/Moroccan_business_signature_with_portrait_and_skyline.png"
           width="600" height="auto"
           alt="Oumaima Mhijir — Présidente Fondatrice - L’Observatoire Social"
           style="display:block;width:100%;max-width:600px;height:auto;border:0;">
    </a>
  </td>
</tr>

    <!-- SITE BAND -->
    <tr><td class="px" bgcolor="#0E2338" align="center" style="background:#0E2338;padding:18px 24px;">
      <div style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:12px;line-height:18px;color:#FFFFFF;letter-spacing:.5px;">
        <a href="https://www.the-social-observatory.com/" target="_blank" style="color:#C9A24A;text-decoration:none;font-weight:700;white-space:nowrap;">the-social-observatory.com</a>
        <span style="white-space:nowrap;">&nbsp;&middot;&nbsp; Casablanca Finance City</span>
      </div>
    </td></tr>

  </table>
</td></tr>
</table>
</body>
</html>