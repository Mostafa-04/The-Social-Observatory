
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">

    <title>L'Observatoire Social</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
        }

        img {
            border: 0;
            display: block;
        }

        a {
            color: #8E6B22;
        }

        @media only screen and (max-width: 620px) {
            .container {
                width: 100% !important;
                border-radius: 0 !important;
            }

            .px {
                padding-left: 24px !important;
                padding-right: 24px !important;
            }

            .title {
                font-size: 22px !important;
                line-height: 30px !important;
            }

            .group-title {
                font-size: 17px !important;
            }
        }
    </style>
</head>

<body style="margin:0;padding:0;background:#EFE8DA;">

@php
    $isFemale = (bool) ($isFemale ?? false);
    $firstName = trim((string) ($firstName ?? ''));

    $greeting = $isFemale ? 'Chère' : 'Cher';
    $present = $isFemale ? 'présente' : 'présent';
    $interested = $isFemale ? 'intéressée' : 'intéressé';
@endphp

<!-- PREHEADER -->

<div style="display:none;max-height:0;overflow:hidden;
    font-size:1px;line-height:1px;color:#EFE8DA;opacity:0;">

    Découvrez L'Observatoire Social et ses huit groupes de travail continentaux.

</div>

<table role="presentation" width="100%" cellpadding="0"
       cellspacing="0" border="0" bgcolor="#EFE8DA"
       style="background:#EFE8DA;">

    <tr>
        <td align="center" style="padding:28px 10px 36px;">

            <table role="presentation" class="container"
                   width="600" cellpadding="0" cellspacing="0"
                   border="0"
                   style="width:600px;max-width:600px;
                   background:#FFFDF8;border-radius:10px;overflow:hidden;">

                <!-- HEADER IMAGE -->

                <tr>
                    <td style="padding:0;font-size:0;">
                        <a href="https://www.the-social-observatory.com/">
                            <img
                                src="https://res.cloudinary.com/bwdrqepk/image/upload/v1792340354/Golden_Moroccan_arch_and_global_panorama.png"
                                width="600"
                                alt="L'Observatoire Social"
                                style="width:100%;max-width:600px;height:auto;">
                        </a>
                    </td>
                </tr>

                <!-- TITLE -->

                <tr>
                    <td class="px" bgcolor="#0E2338"
                        style="background:#0E2338;padding:28px 48px 30px;
                        border-bottom:3px solid #C9A24A;">

                        <div class="title"
                             style="font-family:Georgia,serif;font-size:26px;
                             line-height:34px;color:#FFFFFF;">

                            De la dynamique du livre blanc "Le Maroc Social 2030 : Quatre chantiers de dignité pour insuffler un Maroc Social en 2030" à <span style="color:#C9A24A;font-style:italic;"> L'Observatoire Social / The Social Observatory</span>

                        </div>

                    </td>
                </tr>

                <!-- BODY -->

                <tr>
                    <td class="px" style="padding:40px 48px 12px;">

                        <!-- PERSONALIZED GREETING -->

                        <p style="margin:0 0 22px;font-family:Georgia,serif;
                            font-size:16px;line-height:1.7;color:#2A2F36;">

                            <strong style="color:#0E2338;font-size:17px;">

                                @if($firstName !== '')
                                    {{ $greeting }} {{ strtoupper($firstName) }},
                                @else
                                    Madame, Monsieur,
                                @endif

                            </strong>

                        </p>

                        <!-- INTRODUCTION -->

                        <p style="margin:0 0 18px;font-family:Georgia,serif;
                            font-size:16px;line-height:1.7;color:#2A2F36;">

                            En janvier 2025, vous étiez
                            {{ $present }}
                            au lancement de l’ouvrage « Le Maroc Social 2030,
                            quatre chantiers de dignité pour insuffler un Maroc
                            social en 2030 ».

                            Je reviens aujourd’hui vers vous pour vous présenter
                            ce que cette dynamique est devenue.

                        </p>

                        <!-- OBSERVATORY PRESENTATION -->

                        <p style="margin:0 0 18px;font-family:Georgia,serif;
                            font-size:16px;line-height:1.7;color:#2A2F36;">

                            Elle a donné naissance à

                            <strong style="color:#0E2338;">
                                L’Observatoire Social - The Social Observatory
                            </strong>,

                            un Think &amp; Do Tank indépendant, non partisan et
                            apolitique, basé à Casablanca Finance City et opérant
                            à l’échelle du continent africain.

                            Sa mission :

                            <strong style="color:#0E2338;">observer</strong>
                            les réalités sociales,

                            <strong style="color:#0E2338;">comprendre</strong>
                            les dynamiques qui les traversent,

                            <strong style="color:#0E2338;">anticiper</strong>
                            les transformations,

                            et <strong style="color:#0E2338;">agir</strong>
                            par l’expérimentation et le renforcement des capacités,
                            tout en éclairant les décideurs publics grâce à une
                            donnée sociale rigoureuse et endogène.

                        </p>

                        <!-- NEW SIGNATURE / SLOGAN -->

                        <p style="margin:0 0 22px;text-align:center;
                            font-family:Arial,sans-serif;font-size:13px;
                            line-height:1.8;letter-spacing:1.5px;
                            font-weight:bold;color:#8E6B22;">

                            OBSERVER. COMPRENDRE. ANTICIPER. AGIR.

                        </p>

                        <!-- EXPLANATION -->

                        <p style="margin:0 0 18px;font-family:Georgia,serif;
                            font-size:16px;line-height:1.7;color:#2A2F36;">

                            Ce passage du Maroc au continent mérite une explication.

                            Vous vous êtes
                            {{ $interested }}
                            à une cause marocaine, et c’est bien depuis le Maroc
                            que nous continuons de travailler.

                            Mais le Maroc ne traitera seul ni la question du travail,
                            ni celle des migrations, du vieillissement ou de la
                            protection sociale : ces réalités sont continentales
                            par nature, et les instruments qui les mesurent se
                            décident à cette échelle-là.

                            Penser le progrès social depuis l’Afrique, ce n’est
                            pas s’éloigner du Maroc - c’est lui donner son véritable
                            cadre d’analyse et sa pleine capacité d’influence.

                        </p>

                        <!-- SEPARATOR -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin:20px 0 26px;">

                            <tr>
                                <td width="45%" style="border-bottom:1px solid #E8DFCC;">
                                    &nbsp;
                                </td>

                                <td width="10%" align="center"
                                    style="font-family:Georgia,serif;
                                    font-size:14px;color:#C9A24A;">
                                    &#9670;
                                </td>

                                <td width="45%" style="border-bottom:1px solid #E8DFCC;">
                                    &nbsp;
                                </td>
                            </tr>

                        </table>

                        <!-- GROUPS INTRODUCTION -->

                        <p style="margin:0 0 18px;font-family:Georgia,serif;
                            font-size:16px;line-height:1.7;color:#2A2F36;">

                            Concrètement, notre architecture repose sur cinq
                            piliers stratégiques verticaux, traversés par trois
                            forces transversales.

                            Huit groupes de travail continentaux en découlent :
                            cinq qui portent les thématiques, trois qui les
                            éclairent toutes.

                            Ils sont le lieu où se conduisent nos exercices
                            d'observation thématiques et où se construisent
                            nos positions publiques.

                        </p>

                        <!-- FIVE VERTICAL PILLARS TITLE -->

                        <p style="margin:0 0 16px;font-family:Georgia,serif;
                            font-size:19px;line-height:1.4;color:#0E2338;
                            font-weight:bold;">

                            LES CINQ PILIERS VERTICAUX

                        </p>

                        <!-- GROUP 1 -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-bottom:12px;">

                            <tr>
                                <td width="4" bgcolor="#C9A24A"></td>

                                <td bgcolor="#F8F1E2" style="padding:17px 20px;">

                                    <div class="group-title"
                                         style="font-family:Georgia,serif;
                                         font-size:18px;font-weight:bold;
                                         line-height:1.4;color:#0E2338;">

                                        1 · Capital humain et travail

                                    </div>

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:14px;line-height:1.7;
                                        color:#5F6670;padding-top:7px;">

                                        Éducation, orientation scolaire et
                                        professionnelle, enseignement et formation
                                        techniques et professionnels, apprentissage
                                        tout au long de la vie ; compétences et
                                        employabilité ; NEETs et néo-NEETs ;
                                        entrepreneuriat ; et cette économie que
                                        l'on dit informelle, et que nous appelons
                                        l'économie majoritaire.

                                    </div>

                                </td>
                            </tr>
                        </table>

                        <!-- GROUP 2 -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-bottom:12px;">

                            <tr>
                                <td width="4" bgcolor="#C9A24A"></td>

                                <td bgcolor="#F8F1E2" style="padding:17px 20px;">

                                    <div class="group-title"
                                         style="font-family:Georgia,serif;
                                         font-size:18px;font-weight:bold;
                                         line-height:1.4;color:#0E2338;">

                                        2 · Genre, inclusion et capacités diverses

                                    </div>

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:14px;line-height:1.7;
                                        color:#5F6670;padding-top:7px;">

                                        Autonomisation des femmes, inclusion des
                                        personnes en situation de handicap,
                                        travailleurs vulnérables, travail invisible
                                        et travail de soin, violences basées
                                        sur le genre.

                                    </div>

                                </td>
                            </tr>
                        </table>

                        <!-- GROUP 3 -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-bottom:12px;">

                            <tr>
                                <td width="4" bgcolor="#C9A24A"></td>

                                <td bgcolor="#F8F1E2" style="padding:17px 20px;">

                                    <div class="group-title"
                                         style="font-family:Georgia,serif;
                                         font-size:18px;font-weight:bold;
                                         line-height:1.4;color:#0E2338;">

                                        3 · Santé, protection sociale et transitions démographiques

                                    </div>

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:14px;line-height:1.7;
                                        color:#5F6670;padding-top:7px;">

                                        Santé publique, systèmes de protection
                                        sociale, dynamiques démographiques,
                                        vieillissement, fécondité et solidarités
                                        intergénérationnelles, bien-être
                                        des populations.

                                    </div>

                                </td>
                            </tr>
                        </table>

                        <!-- GROUP 4 -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-bottom:12px;">

                            <tr>
                                <td width="4" bgcolor="#C9A24A"></td>

                                <td bgcolor="#F8F1E2" style="padding:17px 20px;">

                                    <div class="group-title"
                                         style="font-family:Georgia,serif;
                                         font-size:18px;font-weight:bold;
                                         line-height:1.4;color:#0E2338;">

                                        4 · Mobilité, migration et diaspora

                                    </div>

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:14px;line-height:1.7;
                                        color:#5F6670;padding-top:7px;">

                                        Migrations intra-africaines, diaspora
                                        et circulation des talents, urbanisation,
                                        mobilités liées au climat.

                                    </div>

                                </td>
                            </tr>
                        </table>

                        <!-- GROUP 5 -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-bottom:24px;">

                            <tr>
                                <td width="4" bgcolor="#C9A24A"></td>

                                <td bgcolor="#F8F1E2" style="padding:17px 20px;">

                                    <div class="group-title"
                                         style="font-family:Georgia,serif;
                                         font-size:18px;font-weight:bold;
                                         line-height:1.4;color:#0E2338;">

                                        5 · Gouvernance, démocratie et contrat social

                                    </div>

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:14px;line-height:1.7;
                                        color:#5F6670;padding-top:7px;">

                                        Confiance dans les institutions,
                                        participation démocratique et redevabilité,
                                        dialogue État-citoyens, engagement civique
                                        et volontariat des jeunes.

                                    </div>

                                </td>
                            </tr>
                        </table>

                        <!-- THREE TRANSVERSAL FORCES TITLE -->

                        <p style="margin:8px 0 16px;font-family:Georgia,serif;
                            font-size:19px;line-height:1.4;color:#0E2338;
                            font-weight:bold;">

                            LES TROIS FORCES TRANSVERSALES

                        </p>

                        <!-- GROUP 6 -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-bottom:12px;">

                            <tr>
                                <td width="4" bgcolor="#C9A24A"></td>

                                <td bgcolor="#F8F1E2" style="padding:17px 20px;">

                                    <div class="group-title"
                                         style="font-family:Georgia,serif;
                                         font-size:18px;font-weight:bold;
                                         line-height:1.4;color:#0E2338;">

                                        6 · Intelligence artificielle, technologies et souveraineté numérique

                                    </div>

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:14px;line-height:1.7;
                                        color:#5F6670;padding-top:7px;">

                                        Qui produit la donnée africaine, qui la
                                        détient, qui l'exploite et qui en tire
                                        la valeur. Souveraineté des données,
                                        inclusion numérique, économie des
                                        plateformes et du mobile money, et
                                        intelligence artificielle appliquée
                                        aux services publics — y compris la
                                        question de savoir si des modèles
                                        entraînés ailleurs savent lire les
                                        réalités africaines.

                                    </div>

                                </td>
                            </tr>
                        </table>

                        <!-- GROUP 7 -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-bottom:12px;">

                            <tr>
                                <td width="4" bgcolor="#C9A24A"></td>

                                <td bgcolor="#F8F1E2" style="padding:17px 20px;">

                                    <div class="group-title"
                                         style="font-family:Georgia,serif;
                                         font-size:18px;font-weight:bold;
                                         line-height:1.4;color:#0E2338;">

                                        7 · Climat, durabilité et justice environnementale

                                    </div>

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:14px;line-height:1.7;
                                        color:#5F6670;padding-top:7px;">

                                        L'Afrique contribue le moins au
                                        dérèglement climatique et en supporte
                                        le plus les effets. Mobilités induites
                                        par le climat, sécurité alimentaire,
                                        emplois de la transition, santé
                                        environnementale — et la question
                                        qui les traverse toutes : qui paie
                                        le coût d'une transition dont il
                                        n'est pas responsable.

                                    </div>

                                </td>
                            </tr>
                        </table>

                        <!-- GROUP 8 -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-bottom:24px;">

                            <tr>
                                <td width="4" bgcolor="#C9A24A"></td>

                                <td bgcolor="#F8F1E2" style="padding:17px 20px;">

                                    <div class="group-title"
                                         style="font-family:Georgia,serif;
                                         font-size:18px;font-weight:bold;
                                         line-height:1.4;color:#0E2338;">

                                        8 · Territoires, légitimité et mise en œuvre

                                    </div>

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:14px;line-height:1.7;
                                        color:#5F6670;padding-top:7px;">

                                        Un même enjeu ne se lit jamais de la
                                        même manière d'un territoire à l'autre.
                                        Qui parle au nom du territoire, et à
                                        quel titre ? Qui détient la légitimité
                                        de dire ce qui, ici, constitue un
                                        progrès ? Comment un territoire
                                        contribue-t-il à produire sa propre
                                        donnée plutôt que de la subir ? Et que
                                        devient une politique publique une
                                        fois qu'elle atteint le terrain — qui
                                        l'absorbe, qui l'adapte, qui la détourne,
                                        qui l'ignore ?

                                    </div>

                                </td>
                            </tr>
                        </table>

                        <!-- GENDER TRANSVERSAL NOTE -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin:0 0 24px;">

                            <tr>
                                <td bgcolor="#F8F1E2"
                                    style="padding:17px 20px;
                                    border-left:4px solid #0E2338;">

                                    <p style="margin:0;font-family:Georgia,serif;
                                        font-size:14px;line-height:1.8;
                                        color:#2A2F36;">

                                        <strong style="color:#0E2338;">
                                            À noter :
                                        </strong>

                                        Le genre est par ailleurs appliqué
                                        comme grille d'analyse sur l'ensemble
                                        des piliers, en plus d'être un pilier
                                        à part entière.

                                    </p>

                                </td>
                            </tr>
                        </table>

                        <!-- CTA -->

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin:20px 0 24px;">

                            <tr>
                                <td align="center" bgcolor="#0E2338"
                                    style="background:#0E2338;border-radius:5px;">

                                    <a href="{{ $joinUrl }}"
                                       target="_blank"
                                       style="display:inline-block;padding:17px 25px;
                                       font-family:Arial,sans-serif;font-size:15px;
                                       font-weight:bold;line-height:20px;
                                       color:#FFFFFF;text-decoration:none;">

                                        Je rejoins un groupe de travail

                                    </a>

                                </td>
                            </tr>
                        </table>

                        <!-- APPLICATION / CANDIDATURE -->

                        <p style="margin:0 0 22px;font-family:Georgia,serif;
                            font-size:15px;line-height:1.7;color:#2A2F36;">

                            Chaque candidature est examinée par notre comité
                            scientifique : nos groupes travaillent en format
                            restreint, avec une composition construite pour
                            équilibrer les disciplines, les territoires et les
                            types d’acteurs représentés.

                        </p>

                    </td>
                </tr>

                <!-- FOLLOW US -->

                <tr>
                    <td class="px" style="padding:6px 48px;">

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0">

                            <tr>
                                <td align="center" bgcolor="#F8F1E2"
                                    style="background:#F8F1E2;border:1px solid #E8DFCC;
                                    border-radius:10px;padding:26px 20px;">

                                    <div style="font-family:Arial,sans-serif;
                                        font-size:11px;font-weight:bold;
                                        letter-spacing:2.5px;text-transform:uppercase;
                                        color:#8E6B22;">

                                        Suivez l'Observatoire

                                    </div>

                                    <p style="margin:12px 0 18px;
                                        font-family:Georgia,serif;
                                        font-size:15px;line-height:1.65;
                                        color:#2A2F36;">

                                        Nous vous invitons à découvrir
                                        L’Observatoire Social et à suivre son actualité,
                                        alors que de nouveaux projets et rendez-vous
                                        se préparent.

                                    </p>

                                    <!-- SOCIAL LINKS (FACEBOOK REMOVED) -->

                                    <p style="margin:0;font-family:Arial,sans-serif;
                                        font-size:14px;line-height:2.2;">

                                        <a href="https://www.the-social-observatory.com/"
                                           style="color:#0E2338;font-weight:bold;">
                                            Site web
                                        </a>

                                        &nbsp; | &nbsp;

                                        <a href="https://www.linkedin.com/company/thesocialobservatory/"
                                           style="color:#0A66C2;font-weight:bold;">
                                            LinkedIn
                                        </a>

                                        &nbsp; | &nbsp;

                                        <a href="https://www.instagram.com/thesocialobservatory/"
                                           style="color:#C13584;font-weight:bold;">
                                            Instagram
                                        </a>

                                    </p>

                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                <!-- CLOSING -->

                <tr>
                    <td class="px" style="padding:30px 48px 24px;">

                        <p style="margin:0 0 18px;font-family:Georgia,serif;
                            font-size:16px;line-height:1.7;color:#2A2F36;">

                            Enfin, retenez la date du 12 décembre :
                            nous réunirons la communauté de l’Observatoire
                            pour un premier grand rendez-vous.

                            L’invitation et le programme vous parviendront
                            dans les prochains jours.

                        </p>

                        <p style="margin:0;font-family:Georgia,serif;
                            font-size:16px;line-height:1.7;color:#2A2F36;
                            font-style:italic;">

                            Chaleureusement,

                        </p>

                        <div style="font-family:Arial,sans-serif;
                            font-size:13px;line-height:1.5;color:#8E6B22;
                            padding-top:5px;">

                            Présidente Fondatrice - L’Observatoire Social

                        </div>

                    </td>
                </tr>

                <!-- SIGNATURE IMAGE -->

                <tr>
                    <td style="padding:0;font-size:0;">

                        <img
                            src="https://i.postimg.cc/B6jFhSPx/signature-oumaima-mhijir-design-(2).png"
                            width="600"
                            alt="Oumaima Mhijir - Présidente Fondatrice"
                            style="width:100%;max-width:600px;height:auto;"
                            />

                    </td>
                </tr>

                <!-- FOOTER -->

                <tr>
                    <td class="px" bgcolor="#0E2338" align="center"
                        style="background:#0E2338;padding:18px 24px;">

                        <div style="font-family:Arial,sans-serif;
                            font-size:12px;line-height:18px;color:#FFFFFF;">

                            <a href="https://www.the-social-observatory.com/"
                               style="color:#C9A24A;text-decoration:none;font-weight:bold;">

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
