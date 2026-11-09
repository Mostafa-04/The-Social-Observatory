<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Confirmation du retrait – L’Observatoire Social</title>
    <style>
        *{box-sizing:border-box;}
        body{
            margin:0;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:28px 14px;
            background:#EFE8DA;
            font-family:Georgia,'Times New Roman',Times,serif;
            color:#2A2F36;
            -webkit-text-size-adjust:100%;
        }
        .card{
            width:100%;
            max-width:600px;
            background:#FFFDF8;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 2px 14px rgba(14,35,56,.10);
        }
        .banner{display:block;width:100%;height:auto;}
        .band{
            background:#0E2338;
            border-bottom:3px solid #C9A24A;
            padding:26px 40px 28px;
            text-align:center;
        }
        .label{
            font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;
            font-size:11px;
            font-weight:700;
            letter-spacing:2.5px;
            text-transform:uppercase;
            color:#C9A24A;
            margin:0 0 10px;
        }
        .band h1{
            margin:0;
            font-size:26px;
            line-height:1.3;
            font-weight:normal;
            color:#fff;
        }
        .band h1 em{color:#C9A24A;}
        .content{padding:38px 44px 34px;text-align:center;}
        .content p{margin:0 0 16px;font-size:16px;line-height:1.7;}
        .content .greeting strong{color:#0E2338;font-size:17px;}
        .question{
            margin:24px 0 28px;
            padding:18px 22px;
            background:#F8F1E2;
            border-left:4px solid #C9A24A;
            text-align:left;
        }
        .question p{margin:0;font-size:16px;line-height:1.6;color:#0E2338;}
        .actions{
            display:flex;
            flex-wrap:wrap;
            gap:12px;
            justify-content:center;
            align-items:center;
        }
        .btn{
            display:inline-block;
            padding:13px 26px;
            border-radius:999px;
            font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;
            font-size:14px;
            font-weight:700;
            line-height:18px;
            text-decoration:none;
            cursor:pointer;
            transition:background .2s,color .2s;
        }
        .btn-danger{
            background:#fff;
            color:#0E2338;
            border:1.5px solid #0E2338;
        }
        .btn-danger:hover{background:#0E2338;color:#fff;}
        .btn-danger span{color:#C9A24A;padding-right:6px;}
        .btn-secondary{
            background:#0E2338;
            color:#fff;
            border:1.5px solid #0E2338;
        }
        .btn-secondary:hover{background:#1b3a58;}
        .note{
            margin:24px 0 0;
            font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;
            font-size:13px;
            line-height:1.6;
            color:#5F6670;
        }
        .footer{
            background:#0E2338;
            padding:18px 24px;
            text-align:center;
            font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;
            font-size:12px;
            color:#fff;
            letter-spacing:.5px;
        }
        .footer a{color:#C9A24A;text-decoration:none;font-weight:700;}
        @media (max-width:520px){
            .band{padding:22px 24px 24px;}
            .band h1{font-size:22px;}
            .content{padding:30px 24px 28px;}
            .btn{width:100%;text-align:center;}
        }
    </style>
</head>
<body>

    <main class="card">

        <img class="banner"
             src="https://res.cloudinary.com/bwdrqepk/image/upload/v1792340354/Golden_Moroccan_arch_and_global_panorama.png"
             alt="L’Observatoire Social - The Social Observatory">

        <div class="band">
            <p class="label">Groupes de travail</p>
            <h1>Confirmation de votre <em>retrait</em></h1>
        </div>

        <div class="content">

            <p class="greeting">
                Bonjour <strong>{{ $registration->full_name }}</strong>,
            </p>

            <div class="question">
                <p>Souhaitez-vous réellement vous retirer de ce groupe de travail&nbsp;?</p>
            </div>

            <form method="POST" action="{{ $withdrawUrl }}">
                @csrf

                <div class="actions">
                    <button type="submit" class="btn btn-danger">
                        <span>&#10005;</span>Oui, je confirme mon retrait
                    </button>

                    <a class="btn btn-secondary" href="https://www.the-social-observatory.com/">
                        Non, retour au site
                    </a>
                </div>
            </form>

            <p class="note">
                Si vous avez cliqué par erreur, vous pouvez simplement fermer cette page&nbsp;: aucune modification ne sera effectuée.
            </p>

        </div>

        <div class="footer">
            <a href="https://www.the-social-observatory.com/">the-social-observatory.com</a>
            &nbsp;&middot;&nbsp; Casablanca Finance City
        </div>

    </main>

</body>
</html>