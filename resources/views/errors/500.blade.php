<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Erreur serveur | Moov Africa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap');

        :root {
            --orange: #FF6B00;
            --blue:   #0033A0;
            --dark:   #1a1a2e;
            --red:    #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Bruit de fond */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            opacity: 0.4;
        }

        /* Lignes de scan */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background: repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(255,255,255,0.01) 2px,
                rgba(255,255,255,0.01) 4px
            );
            pointer-events: none;
        }

        /* Lumière d'ambiance */
        .glow {
            position: fixed;
            width: 600px; height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(239,68,68,0.12) 0%, transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
            animation: glowPulse 3s ease-in-out infinite;
        }
        @keyframes glowPulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
            50%       { transform: translate(-50%, -50%) scale(1.1); opacity: 0.7; }
        }

        /* Carte */
        .error-card {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 3rem 2.5rem;
            max-width: 520px;
            width: 90%;
            border: 1px solid rgba(239,68,68,0.15);
            border-radius: 24px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(20px);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        /* Ligne rouge en haut */
        .error-card::before {
            content: '';
            position: absolute;
            top: 0; left: 10%; right: 10%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--red), transparent);
            border-radius: 0 0 4px 4px;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Logo */
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2rem;
        }
        .brand-dot {
            width: 32px; height: 32px;
            background: var(--orange);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-dot i { color: white; font-size: 0.95rem; }
        .brand-name {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            color: rgba(255,255,255,0.8);
        }

        /* Numéro d'erreur avec effet glitch */
        .error-code {
            font-family: 'Syne', sans-serif;
            font-size: clamp(5rem, 16vw, 8rem);
            font-weight: 800;
            line-height: 1;
            color: white;
            margin-bottom: 0.25rem;
            position: relative;
            display: inline-block;
        }
        .error-code::before,
        .error-code::after {
            content: '500';
            position: absolute;
            top: 0; left: 0; right: 0;
        }
        .error-code::before {
            color: var(--red);
            animation: glitch1 4s infinite;
            clip-path: polygon(0 0, 100% 0, 100% 35%, 0 35%);
        }
        .error-code::after {
            color: #3b82f6;
            animation: glitch2 4s infinite;
            clip-path: polygon(0 65%, 100% 65%, 100% 100%, 0 100%);
        }
        @keyframes glitch1 {
            0%, 90%, 100% { transform: translate(0); }
            92%           { transform: translate(-4px, 2px); }
            94%           { transform: translate(4px, -2px); }
            96%           { transform: translate(-2px, 1px); }
        }
        @keyframes glitch2 {
            0%, 90%, 100% { transform: translate(0); }
            92%           { transform: translate(4px, -2px); }
            94%           { transform: translate(-4px, 2px); }
            96%           { transform: translate(2px, -1px); }
        }

        /* Icône */
        .error-icon-wrap {
            width: 72px; height: 72px;
            background: rgba(239,68,68,0.1);
            border: 1.5px solid rgba(239,68,68,0.25);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 1rem auto 1.5rem;
        }
        .error-icon-wrap i { font-size: 2rem; color: var(--red); }

        .error-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.75rem;
        }
        .error-message {
            color: rgba(255,255,255,0.45);
            font-size: 0.92rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        /* Badge statut */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.2);
            color: #fca5a5;
            font-size: 0.78rem;
            padding: 5px 14px;
            border-radius: 50px;
            margin-bottom: 2rem;
        }
        .status-dot {
            width: 7px; height: 7px;
            background: var(--red);
            border-radius: 50%;
            animation: blink 1.2s ease-in-out infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.2; }
        }

        /* Divider */
        .divider {
            width: 50px; height: 2px;
            background: linear-gradient(90deg, rgba(239,68,68,0.5), transparent);
            margin: 0.75rem auto 1.5rem;
            border-radius: 2px;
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
            box-shadow: 0 8px 24px rgba(255,107,0,0.3);
            color: white;
        }
        .btn-secondary-error {
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.65);
            border: 1px solid rgba(255,255,255,0.1);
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
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateY(-2px);
        }

        /* Code ref */
        .error-ref {
            margin-top: 2rem;
            color: rgba(255,255,255,0.2);
            font-size: 0.72rem;
            font-family: monospace;
        }
    </style>
</head>
<body>

<div class="glow"></div>

<div class="error-card">

    <div class="brand">
        <div class="brand-dot"><i class="bi bi-wifi"></i></div>
        <span class="brand-name">Moov Africa CI</span>
    </div>

    <div class="error-code">500</div>

    <div class="status-badge">
        <div class="status-dot"></div>
        Incident détecté
    </div>

    <div class="error-icon-wrap">
        <i class="bi bi-exclamation-triangle-fill"></i>
    </div>

    <h1 class="error-title">Erreur interne du serveur</h1>
    <div class="divider"></div>
    <p class="error-message">
        Une erreur inattendue s'est produite sur nos serveurs.<br>
        Nos équipes techniques ont été notifiées.<br>
        Veuillez réessayer dans quelques instants.
    </p>

    <div class="btn-group-error">
        <a href="{{ route('dashboard') }}" class="btn-primary-error">
            <i class="bi bi-house"></i> Tableau de bord
        </a>
        <a href="javascript:window.location.reload()" class="btn-secondary-error">
            <i class="bi bi-arrow-clockwise"></i> Réessayer
        </a>
    </div>

    <div class="error-ref">
        Ref : {{ date('YmdHis') }} · {{ request()->url() }}
    </div>

</div>

</body>
</html>