<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page introuvable | Moov Africa</title>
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
            background: #f5f6fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Grille de fond */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0,51,160,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,51,160,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        /* Blob décoratif */
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            opacity: 0.15;
        }
        .blob-1 {
            width: 400px; height: 400px;
            background: var(--orange);
            top: -100px; right: -100px;
            animation: blobMove 10s ease-in-out infinite;
        }
        .blob-2 {
            width: 300px; height: 300px;
            background: var(--blue);
            bottom: -80px; left: -80px;
            animation: blobMove 12s ease-in-out infinite reverse;
        }
        @keyframes blobMove {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%       { transform: translate(20px, -20px) scale(1.05); }
            66%       { transform: translate(-15px, 15px) scale(0.95); }
        }

        /* Carte */
        .error-card {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 3.5rem 2.5rem;
            max-width: 540px;
            width: 90%;
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08), 0 1px 0 rgba(255,107,0,0.1) inset;
            animation: popIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.92) translateY(20px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* Logo */
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2rem;
            padding: 8px 16px;
            background: rgba(255,107,0,0.06);
            border-radius: 50px;
        }
        .brand-dot {
            width: 28px; height: 28px;
            background: var(--orange);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-dot i { color: white; font-size: 0.85rem; }
        .brand-name {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--dark);
        }

        /* Illustration 404 */
        .error-illustration {
            position: relative;
            margin: 0 auto 1.5rem;
            width: 160px; height: 160px;
        }
        .error-code {
            font-family: 'Syne', sans-serif;
            font-size: 5.5rem;
            font-weight: 800;
            line-height: 1;
            color: var(--dark);
            position: relative;
            z-index: 1;
        }
        .error-code span { color: var(--orange); }

        .signal-waves {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 160px; height: 160px;
        }
        .signal-waves span {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            border: 2px solid var(--orange);
            border-radius: 50%;
            opacity: 0;
            animation: wave 3s ease-out infinite;
        }
        .signal-waves span:nth-child(1) { width: 60px;  height: 60px;  animation-delay: 0s; }
        .signal-waves span:nth-child(2) { width: 100px; height: 100px; animation-delay: 0.8s; }
        .signal-waves span:nth-child(3) { width: 140px; height: 140px; animation-delay: 1.6s; }
        @keyframes wave {
            0%   { opacity: 0.6; transform: translate(-50%, -50%) scale(0.8); }
            100% { opacity: 0;   transform: translate(-50%, -50%) scale(1.2); }
        }

        .error-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.75rem;
        }
        .error-message {
            color: #6b7280;
            font-size: 0.93rem;
            line-height: 1.7;
            margin-bottom: 0.5rem;
        }
        .error-url {
            display: inline-block;
            background: #f3f4f6;
            color: #9ca3af;
            font-size: 0.78rem;
            padding: 4px 12px;
            border-radius: 6px;
            margin-bottom: 2rem;
            font-family: monospace;
            word-break: break-all;
        }

        /* Séparateur */
        .divider {
            width: 50px; height: 3px;
            background: linear-gradient(90deg, var(--orange), #ff9a4d);
            margin: 1rem auto 1.5rem;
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
            background: white;
            color: var(--dark);
            border: 1.5px solid #e5e7eb;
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
            border-color: var(--orange);
            color: var(--orange);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<div class="error-card">

    <div class="brand">
        <div class="brand-dot"><i class="bi bi-wifi"></i></div>
        <span class="brand-name">Moov Africa CI</span>
    </div>

    <div class="error-illustration">
        <div class="signal-waves">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="error-code">4<span>0</span>4</div>
    </div>

    <h1 class="error-title">Page introuvable</h1>
    <div class="divider"></div>
    <p class="error-message">
        La page que vous recherchez n'existe pas ou a été déplacée.<br>
        Vérifiez l'adresse ou revenez à l'accueil.
    </p>
    <div class="error-url">{{ request()->url() }}</div>

    <div class="btn-group-error">
        <a href="{{ route('dashboard') }}" class="btn-primary-error">
            <i class="bi bi-house"></i> Tableau de bord
        </a>
        <a href="{{ url()->previous() }}" class="btn-secondary-error">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

</div>

</body>
</html>