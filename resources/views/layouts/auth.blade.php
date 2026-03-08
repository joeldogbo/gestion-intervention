<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Connexion') - Moov Africa CI</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #eef3f9, #dfe9f5);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-container {
            width: 100%;
            max-width: 1100px;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0, 51, 160, 0.15);
            display: flex;
        }

        /* LEFT SIDE */
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #0033A0, #001f66);
            color: white;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo-block {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 55px;
            height: 55px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon i {
            font-size: 1.8rem;
            color: #FF6B00;
        }

        .logo-block h1 {
            font-size: 1.4rem;
            margin: 0;
            font-weight: 600;
        }

        .logo-block span {
            font-size: 0.85rem;
            color: #FF6B00;
        }

        .left-content h2 {
            font-size: 2rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .left-content h2 span {
            color: #FF6B00;
            display: block;
            font-size: 2.4rem;
        }

        .features div {
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
            opacity: 0.95;
        }

        .features i {
            color: #FF6B00;
        }

        .left-footer {
            font-size: 0.8rem;
            opacity: 0.6;
        }

        /* RIGHT SIDE */
        .auth-right {
            flex: 1;
            padding: 70px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-right h3 {
            color: #0033A0;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .auth-right p {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #0033A0;
            opacity: 0.5;
        }

        .form-control-custom {
            width: 100%;
            padding: 13px 15px 13px 45px;
            border-radius: 10px;
            border: 1.5px solid #d9e2ef;
            background: #f9fbff;
            transition: 0.3s;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #FF6B00;
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.15);
        }

        .btn-moov {
            background: #FF6B00;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
            width: 100%;
        }

        .btn-moov:hover {
            background: #e55a00;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 107, 0, 0.3);
        }

        .auth-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .auth-options a {
            color: #FF6B00;
            text-decoration: none;
        }

        .auth-options a:hover {
            text-decoration: underline;
        }

        /* MOBILE */
        @media(max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }

            .auth-left,
            .auth-right {
                padding: 40px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-container">

        <!-- LEFT -->
        <div class="auth-left">
            <div>
                <div class="logo-block">
                    <div class="logo-icon">
                        <i class="bi bi-wifi"></i>
                    </div>
                    <div>
                        <h1>Moov Africa CI</h1>
                        <span>Gestion des Interventions</span>
                    </div>
                </div>

                <div class="left-content mt-5">
                    <h2>
                        Bienvenue dans
                        <span>votre espace</span>
                    </h2>

                    <div class="features mt-4">
                        <div><i class="bi bi-tools"></i> Gestion des interventions</div>
                        <div><i class="bi bi-clock-history"></i> Suivi en temps réel</div>
                        <div><i class="bi bi-shield-check"></i> Accès sécurisé</div>
                    </div>
                </div>
            </div>

            <div class="left-footer">
                © {{ date('Y') }} Moov Africa CI - Plateforme sécurisée
            </div>
        </div>

        <!-- RIGHT -->
        <div class="auth-right">
            <h3>Connexion</h3>
            <p>Accédez à votre espace de gestion</p>

            @yield('content')

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
