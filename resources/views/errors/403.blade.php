<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Accès refusé | Moov Africa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap');

        :root {
            --orange: #FF6B00;
            --blue:   #0033A0;
            --dark:   #1a1a2e;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Fond animé */
        .bg-circles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }
        .bg-circles span {
            position: absolute;
            border-radius: 50%;
            opacity: 0.06;
            animation: float 8s ease-in-out infinite;
        }
        .bg-circles span:nth-child(1) {
            width: 500px; height: 500px;
            background: var(--orange);
            top: -150px; left: -150px;
            animation-delay: 0s;
        }
        .bg-circles span:nth-child(2) {
            width: 350px; height: 350px;
            background: var(--blue);
            bottom: -100px; right: -100px;
            animation-delay: 3s;
        }
        .bg-circles span:nth-child(3) {
            width: 200px; height: 200px;
            background: var(--orange);
            top: 50%; right: 10%;
            animation-delay: 1.5s;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50%       { transform: translateY(-30px) scale(1.05); }
        }

        /* Carte principale */
        .error-card {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 3rem 2.5rem;
            max-width: 520px;
            width: 90%;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Logo */
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2.5rem;
        }
        .brand-dot {
            width: 36px; height: 36px;
            background: var(--orange);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-dot i { color: white; font-size: 1.1rem; }
        .brand-name {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            color: white;
            letter-spacing: 0.5px;
        }

        /* Numéro d'erreur */
        .error-code {
            font-family: 'Syne', sans-serif;
            font-size: clamp(6rem, 18vw, 9rem);
            font-weight: 800;
            line-height: 1;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--orange), #ff9a4d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 0 40px rgba(255,107,0,0.3));
        }

        /* Icône */
        .error-icon-wrap {
            width: 80px; height: 80px;
            background: rgba(255,107,0,0.12);
            border: 2px solid rgba(255,107,0,0.25);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
            animation: pulse 2.5s ease-in-out infinite;
        }
        .error-icon-wrap i { font-size: 2.2rem; color: var(--orange); }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(255,107,0,0.2); }
            50%       { box-shadow: 0 0 0 12px rgba(255,107,0,0); }
        }

        .error-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.75rem;
        }
        .error-message {
            color: rgba(255,255,255,0.55);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 2.5rem;
        }

        /* Boutons */
        .btn-group-error {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn-primary-error {
            background: var(--orange);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.2s ease;
        }
        .btn-primary-error:hover {
            background: #e05a00;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(255,107,0,0.35);
            color: white;
        }
        .btn-secondary-error {
            background: rgba(255,255,255,0.07);
            color: rgba(255,255,255,0.75);
            border: 1px solid rgba(255,255,255,0.12);
            padding: 12px 28px;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.2s ease;
        }
        .btn-secondary-error:hover {
            background: rgba(255,255,255,0.12);
            color: white;
            transform: translateY(-2px);
        }

        /* Séparateur */
        .divider {
            width: 60px; height: 3px;
            background: linear-gradient(90deg, var(--orange), transparent);
            margin: 1.5rem auto;
            border-radius: 2px;
        }
    </style>
</head>
<body>

<div class="bg-circles">
    <span></span>
    <span></span>
    <span></span>
</div>

<div class="error-card">

    <div class="brand">
        <div class="brand-dot"><i class="bi bi-wifi"></i></div>
        <span class="brand-name">Moov Africa CI</span>
    </div>

    <div class="error-code">403</div>

    <div class="error-icon-wrap">
        <i class="bi bi-shield-lock-fill"></i>
    </div>

    <h1 class="error-title">Accès refusé</h1>
    <div class="divider"></div>
    <p class="error-message">
        Vous n'avez pas les permissions nécessaires pour accéder à cette page.<br>
        Si vous pensez qu'il s'agit d'une erreur, contactez votre administrateur.
    </p>

    <div class="btn-group-error">
        <a href="{{ url()->previous() }}" class="btn-primary-error">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
        <a href="{{ route('dashboard') }}" class="btn-secondary-error">
            <i class="bi bi-house"></i> Tableau de bord
        </a>
    </div>

</div>

</body>
</html>