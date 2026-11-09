<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Retrait confirmé – L’Observatoire Social</title>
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
        .check{
            width:56px;height:56px;
            margin:0 auto 22px;
            border-radius:50%;
            background:#F8F1E2;
            border:1.5px solid #C9A24A;
            color:#8E6B22;
            font-family:Arial,Helvetica,sans-serif;
            font-size:26px;
            line-height:53px;
        }
        .content p{margin:0 0 16px;font-size:16px;line-height:1.7;}
        .divider{
            display:flex;align-items:center;gap:12px;
            margin:26px 0;
            color:#C9A24A;font-size:14px;
        }
        .divider::before,.divider::after{content:"";flex:1;border-bottom:1px solid #E8DFCC;}
        .btn{
            display:inline-block;
            padding:13px 28px;
            background:#0E2338;
            color:#fff;
            text-decoration:none;
            border-radius:999px;
            font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;
            font-size:14px;
            font-weight:700;
            transition:background .2s;
        }
        .btn:hover{background:#1b3a58;}
        .btn span{color:#C9A24A;padding-left:6px;}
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
        }
    </style>
</head>
<body>

    <main class="card">

        <img class="banner"
             src="https://res.cloudinary.com/bwdrqepk/image/upload/v1792340354/Golden_Moroccan_arch_and_global_panorama.png"
             alt="L’Observatoire Social - The Social Observatory">

        <div class="band">
            <p class="label">Confirmation</p>
            <h1>Votre retrait a été <em>confirmé</em></h1>
        </div>

        <div class="content">
            <div class="check" aria-hidden="true">&#10003;</div>

            <p>
                Nous avons bien pris en compte votre décision.
                Vous ne ferez plus partie de ce groupe et ne recevrez plus de communications à ce sujet.
            </p>
            <p>
                Merci pour votre engagement et votre contribution.
            </p>

            <div class="divider">&#9670;</div>

            <a class="btn" href="https://www.the-social-observatory.com/">
                Découvrir l’Observatoire <span>&rarr;</span>
            </a>
        </div>

        <div class="footer">
            <a href="https://www.the-social-observatory.com/">the-social-observatory.com</a>
            &nbsp;&middot;&nbsp; Casablanca Finance City
        </div>

    </main>

</body>
</html>