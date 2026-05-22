<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Moov Africa CI') - Gestion des Interventions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --moov-blue: #0033A0;
            --moov-blue-dark: #002080;
            --moov-orange: #FF6B00;
            --moov-orange-dark: #E55A00;
            --moov-light: #F8FAFD;
            --moov-gray: #E9ECF0;
            --moov-text: #2C3E50;
            --moov-text-light: #6B7A8D;
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--moov-light);
            color: var(--moov-text);
            margin: 0;
        }

        /* SIDEBAR */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--moov-blue) 0%, var(--moov-blue-dark) 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: 4px 0 20px rgba(0, 51, 160, 0.2);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(.4, 0, .2, 1);
        }

        #sidebar .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        #sidebar .brand-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 107, 0, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 107, 0, 0.3);
            flex-shrink: 0;
        }

        #sidebar .brand-icon i {
            color: var(--moov-orange);
            font-size: 1.5rem;
        }

        #sidebar .brand-name {
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        #sidebar .brand-sub {
            color: var(--moov-orange);
            font-size: 0.7rem;
            opacity: 0.9;
        }

        #sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 10px 16px;
            border-radius: 8px;
            margin: 2px 12px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.25s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        #sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 107, 0, 0.2);
            transform: translateX(4px);
        }

        #sidebar .nav-link.active {
            color: white;
            background: var(--moov-orange);
            box-shadow: 0 4px 12px rgba(255, 107, 0, 0.3);
        }

        #sidebar .nav-link i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
        }

        #sidebar .nav-link .badge {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            font-size: 0.68rem;
            padding: 3px 7px;
            border-radius: 20px;
            margin-left: auto;
        }

        #sidebar .nav-link.active .badge {
            background: rgba(255, 255, 255, 0.3);
        }

        #sidebar .nav-section-title {
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 18px 20px 6px;
        }

        .sidebar-user {
            padding: 18px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
            flex-shrink: 0;
        }

        .sidebar-user .user-avatar {
            width: 38px;
            height: 38px;
            background: var(--moov-orange);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-user .user-avatar i {
            color: white;
            font-size: 1rem;
        }

        .sidebar-user .user-name {
            color: white;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .sidebar-user .user-role {
            color: var(--moov-orange);
            font-size: 0.73rem;
        }

        .sidebar-user .logout-btn {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.78rem;
            background: none;
            border: none;
            padding: 5px 0;
            width: 100%;
            text-align: left;
            transition: color 0.2s;
            cursor: pointer;
        }

        .sidebar-user .logout-btn:hover {
            color: var(--moov-orange);
        }

        /* OVERLAY MOBILE */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        #sidebar-overlay.show {
            display: block;
        }

        #sidebar-overlay.visible {
            opacity: 1;
        }

        /* BOUTON HAMBURGER — toujours visible */
        #sidebarToggle {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            width: 38px;
            height: 38px;
            background: none;
            border: none;
            padding: 6px;
            cursor: pointer;
            border-radius: 10px;
            transition: background 0.2s;
            flex-shrink: 0;
        }

        #sidebarToggle:hover {
            background: rgba(0, 51, 160, 0.08);
        }

        #sidebarToggle .hbar {
            display: block;
            width: 20px;
            height: 2px;
            background: var(--moov-blue);
            border-radius: 2px;
            transition: transform 0.3s ease, opacity 0.2s ease, width 0.2s ease;
        }

        #sidebarToggle.open .hbar:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        #sidebarToggle.open .hbar:nth-child(2) {
            opacity: 0;
            width: 0;
        }

        #sidebarToggle.open .hbar:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* ===== SIDEBAR COLLAPSED (desktop) ===== */
        body.sidebar-collapsed #sidebar {
            width: 68px;
        }

        body.sidebar-collapsed #sidebar .brand-name,
        body.sidebar-collapsed #sidebar .brand-sub,
        body.sidebar-collapsed #sidebar .nav-link span,
        body.sidebar-collapsed #sidebar .nav-link .badge,
        body.sidebar-collapsed #sidebar .nav-section-title,
        body.sidebar-collapsed #sidebar .sidebar-user .user-name,
        body.sidebar-collapsed #sidebar .sidebar-user .user-role,
        body.sidebar-collapsed #sidebar .logout-btn span,
        body.sidebar-collapsed #sidebar .sidebar-user .logout-btn {
            display: none !important;
        }

        body.sidebar-collapsed #sidebar .sidebar-header {
            justify-content: center;
            padding: 20px 0;
        }

        body.sidebar-collapsed #sidebar .nav-link {
            justify-content: center;
            margin: 2px 8px;
            padding: 10px;
            position: relative;
        }

        body.sidebar-collapsed #sidebar .nav-link i {
            width: auto;
        }

        body.sidebar-collapsed #sidebar .nav-link[data-label]:hover::after {
            content: attr(data-label);
            position: absolute;
            left: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%);
            background: var(--moov-blue-dark);
            color: white;
            font-size: 0.78rem;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 8px;
            white-space: nowrap;
            z-index: 2000;
            box-shadow: 0 4px 14px rgba(0,0,0,0.2);
            pointer-events: none;
        }

        body.sidebar-collapsed #sidebar .sidebar-user {
            padding: 14px 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        body.sidebar-collapsed #main-content {
            margin-left: 68px !important;
        }

        /* MAIN CONTENT */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s cubic-bezier(.4, 0, .2, 1);
        }

        /* TOPBAR */
        #topbar {
            background: white;
            border-bottom: 1px solid var(--moov-gray);
            padding: 10px 24px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        }

        #topbar h6 {
            color: var(--moov-blue);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1px;
        }

        #topbar small {
            color: var(--moov-text-light) !important;
            font-size: 0.75rem;
        }

        .btn-moov {
            background-color: var(--moov-orange);
            border-color: var(--moov-orange);
            color: white !important;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 10px;
            font-size: 0.83rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.25s ease;
            text-decoration: none;
            border: 1px solid transparent;
        }

        .btn-moov:hover {
            background: var(--moov-orange-dark);
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(255, 107, 0, 0.3);
        }

        #topbar .user-avatar-small {
            width: 36px;
            height: 36px;
            background: var(--moov-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--moov-gray);
            flex-shrink: 0;
        }

        #topbar .user-avatar-small i {
            color: var(--moov-blue);
            font-size: 1rem;
        }

        #topbar .user-name-small {
            color: var(--moov-text);
            font-size: 0.83rem;
            font-weight: 600;
            line-height: 1.2;
        }

        #topbar .user-agence {
            color: var(--moov-text-light);
            font-size: 0.7rem;
        }

        /* CONTENU */
        .page-content {
            padding: 24px;
            flex: 1;
        }

        .card {
            border: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            border-radius: 16px;
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 24px rgba(0, 51, 160, 0.08);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid var(--moov-gray);
            border-radius: 16px 16px 0 0 !important;
            font-weight: 600;
            padding: 16px 20px;
            color: var(--moov-blue);
        }

        .stat-card {
            border-radius: 16px;
            padding: 24px;
            background: white;
            border: 1px solid var(--moov-gray);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            border-color: var(--moov-orange);
            box-shadow: 0 12px 30px rgba(255, 107, 0, 0.1);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .stat-card .stat-icon i {
            color: var(--moov-orange);
            font-size: 1.6rem;
        }

        .stat-card .stat-number {
            color: var(--moov-blue);
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-card .stat-label {
            color: var(--moov-text-light);
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* BADGES */
        .badge {
            font-weight: 500;
            padding: 5px 11px;
            border-radius: 30px;
            font-size: 0.7rem;
        }

        .badge-faible {
            background-color: var(--moov-text-light);
            color: white;
        }

        .badge-moyen {
            background-color: #0dcaf0;
            color: var(--moov-text);
        }

        .badge-urgent {
            background-color: #ffc107;
            color: var(--moov-text);
        }

        .badge-critique {
            background-color: #dc3545;
            color: white;
        }

        .badge-nouveau {
            background-color: var(--moov-blue);
            color: white;
        }

        .badge-en_cours {
            background-color: var(--moov-orange);
            color: white;
        }

        .badge-resolu {
            background-color: #198754;
            color: white;
        }

        .badge-clos {
            background-color: var(--moov-text-light);
            color: white;
        }

        /* TABLE */
        .table {
            color: var(--moov-text);
        }

        .table th {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--moov-text-light);
            border-top: none;
            border-bottom: 1px solid var(--moov-gray);
            padding: 14px 12px;
        }

        .table td {
            padding: 14px 12px;
            vertical-align: middle;
            border-bottom: 1px solid var(--moov-gray);
        }

        .table tbody tr:hover {
            background-color: var(--moov-light);
        }

        .ticket-number {
            font-family: monospace;
            font-size: 0.85rem;
            color: var(--moov-text-light);
        }

        /* TIMELINE */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--moov-gray);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -24px;
            top: 6px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--moov-orange);
            border: 2px solid white;
            box-shadow: 0 0 0 2px var(--moov-orange);
        }

        .timeline-item .timeline-content {
            background: var(--moov-light);
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.9rem;
        }

        /* ALERTS */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 13px 17px;
            font-size: 0.88rem;
        }

        .alert-success {
            background-color: #E3FCE9;
            color: #00A86B;
        }

        .alert-danger {
            background-color: #FFE5E5;
            color: #D63031;
        }

        .comment-prive {
            border-left: 3px solid var(--moov-orange);
            background-color: #FFF8F3;
            padding: 12px 16px;
            border-radius: 8px;
        }

        /* FOOTER */
        .page-footer {
            text-align: center;
            padding: 14px;
            font-size: 0.74rem;
            color: var(--moov-text-light);
            border-top: 1px solid var(--moov-gray);
            margin-top: auto;
        }

        /* UTILITAIRES */
        .text-moov-blue {
            color: var(--moov-blue) !important;
        }

        .text-moov-orange {
            color: var(--moov-orange) !important;
        }

        .bg-moov-blue {
            background-color: var(--moov-blue);
        }

        .bg-moov-orange {
            background-color: var(--moov-orange);
        }

        .bg-moov-light {
            background-color: var(--moov-light);
        }

        .bg-orange-light {
            background-color: rgba(255, 107, 0, 0.08);
        }

        /* ANIMATIONS NOTIFICATIONS */
        @keyframes bellRing {

            0%,
            60%,
            100% {
                transform: rotate(0)
            }

            10% {
                transform: rotate(16deg)
            }

            20% {
                transform: rotate(-13deg)
            }

            30% {
                transform: rotate(10deg)
            }

            40% {
                transform: rotate(-7deg)
            }

            50% {
                transform: rotate(4deg)
            }
        }

        @keyframes badgePop {
            0% {
                transform: translate(-50%, -50%) scale(0)
            }

            70% {
                transform: translate(-50%, -50%) scale(1.35)
            }

            100% {
                transform: translate(-50%, -50%) scale(1)
            }
        }

        @keyframes ddSlide {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.97)
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1)
            }
        }

        @keyframes nIn {
            from {
                opacity: 0;
                transform: translateX(10px)
            }

            to {
                opacity: 1;
                transform: translateX(0)
            }
        }

        @keyframes tIn {
            from {
                opacity: 0;
                transform: translateX(110%)
            }

            to {
                opacity: 1;
                transform: translateX(0)
            }
        }

        @keyframes tOut {
            from {
                opacity: 1;
                transform: translateX(0)
            }

            to {
                opacity: 0;
                transform: translateX(110%)
            }
        }

        @keyframes pDot {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(255, 107, 0, 0.5)
            }

            50% {
                box-shadow: 0 0 0 5px rgba(255, 107, 0, 0)
            }
        }

        #notifBtn {
            transition: background .2s;
        }

        #notifBtn:hover {
            background: rgba(255, 107, 0, 0.1) !important;
        }

        #notifBadge {
            transform: translate(-50%, -50%);
        }

        #notifBadge.pop {
            animation: badgePop .35s cubic-bezier(.36, .07, .19, .97);
        }

        #notifBtn.ringing i {
            display: inline-block;
            animation: bellRing .65s ease;
            transform-origin: top center;
        }

        #notifDropdown {
            animation: ddSlide .2s ease;
        }

        .notif-item {
            animation: nIn .22s ease both;
        }

        .notif-item:nth-child(1) {
            animation-delay: .02s
        }

        .notif-item:nth-child(2) {
            animation-delay: .05s
        }

        .notif-item:nth-child(3) {
            animation-delay: .08s
        }

        .notif-item:nth-child(4) {
            animation-delay: .11s
        }

        #notifDot {
            position: absolute;
            top: 3px;
            right: 3px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--moov-orange);
            border: 2px solid white;
            display: none;
            animation: pDot 1.6s infinite;
        }

        #toast-container {
            position: fixed;
            top: 70px;
            right: 18px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .notif-toast {
            pointer-events: all;
            background: white;
            border-radius: 14px;
            padding: 13px 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.13);
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-width: 280px;
            max-width: 340px;
            animation: tIn .35s cubic-bezier(.34, 1.56, .64, 1) both;
            border-left: 4px solid var(--moov-orange);
            cursor: pointer;
        }

        .notif-toast:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.17);
        }

        .notif-toast.hide {
            animation: tOut .28s ease forwards;
        }

        .notif-toast .t-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .notif-toast .t-msg {
            font-size: 0.81rem;
            font-weight: 500;
            color: #2C3E50;
            line-height: 1.4;
        }

        .notif-toast .t-time {
            font-size: 0.69rem;
            color: #bbb;
            margin-top: 2px;
        }

        .notif-toast .t-close {
            margin-left: auto;
            background: none;
            border: none;
            color: #ccc;
            font-size: 0.95rem;
            cursor: pointer;
            padding: 0;
            flex-shrink: 0;
            transition: color .15s;
        }

        .notif-toast .t-close:hover {
            color: #888;
        }

        /* ===== RESPONSIVE MOBILE (≤ 991px) ===== */
        @media (max-width: 991px) {
            /* Sur mobile la sidebar se cache complètement */
            #sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width) !important;
            }

            #sidebar.sidebar-open {
                transform: translateX(0);
                box-shadow: 8px 0 40px rgba(0, 0, 0, 0.22);
            }

            /* Annuler le collapsed sur mobile */
            body.sidebar-collapsed #sidebar {
                width: var(--sidebar-width) !important;
            }

            body.sidebar-collapsed #main-content {
                margin-left: 0 !important;
            }

            /* Afficher tous les textes sur mobile même si collapsed */
            body.sidebar-collapsed #sidebar .brand-name,
            body.sidebar-collapsed #sidebar .brand-sub,
            body.sidebar-collapsed #sidebar .nav-link span,
            body.sidebar-collapsed #sidebar .nav-link .badge,
            body.sidebar-collapsed #sidebar .nav-section-title,
            body.sidebar-collapsed #sidebar .sidebar-user .user-name,
            body.sidebar-collapsed #sidebar .sidebar-user .user-role,
            body.sidebar-collapsed #sidebar .sidebar-user .logout-btn {
                display: block !important;
            }

            body.sidebar-collapsed #sidebar .sidebar-user {
                padding: 18px 20px;
                justify-content: flex-start;
            }

            body.sidebar-collapsed #sidebar .sidebar-header {
                padding: 24px 20px;
                justify-content: flex-start;
            }

            body.sidebar-collapsed #sidebar .nav-link {
                justify-content: flex-start;
                margin: 2px 12px;
                padding: 10px 16px;
            }

            #main-content {
                margin-left: 0 !important;
            }

            #topbar {
                padding: 9px 16px;
            }

            .page-content {
                padding: 16px;
            }

            #notifDropdown {
                width: min(340px, calc(100vw - 20px)) !important;
            }
        }

        @media (max-width: 575px) {
            #sidebar {
                width: min(260px, 84vw) !important;
            }

            .topbar-username {
                display: none !important;
            }

            .btn-moov .btn-label {
                display: none;
            }

            .btn-moov {
                padding: 7px 10px;
            }

            #toast-container {
                right: 10px;
                left: 10px;
            }

            .notif-toast {
                min-width: unset;
                max-width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <!-- OVERLAY -->
    <div id="sidebar-overlay" aria-hidden="true"></div>

    <!-- SIDEBAR -->
    <nav id="sidebar" aria-label="Navigation principale">
        <div class="sidebar-header">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-icon"><i class="bi bi-wifi"></i></div>
                <div>
                    <div class="brand-name">Moov Africa CI</div>
                    <div class="brand-sub">Gestion des Interventions</div>
                </div>
            </div>
        </div>

        <ul class="nav flex-column mt-2 flex-grow-1" style="overflow-y:auto;overflow-x:hidden;">

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}" data-label="Tableau de bord">
                    <i class="bi bi-speedometer2"></i><span>Tableau de bord</span>
                </a>
            </li>

            <div class="nav-section-title">Helpdesk</div>

            @if (auth()->user()->isClient() || auth()->user()->isAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}"
                    href="{{ route('tickets.index') }}" data-label="{{ auth()->user()->isClient() ? 'Mes demandes' : 'Tickets' }}">
                    <i class="bi bi-ticket-detailed"></i>
                    <span>{{ auth()->user()->isClient() ? 'Mes demandes' : 'Tickets' }}</span>
                    @php
                        $nbNouveaux = auth()->user()->isAdmin()
                            ? \App\Models\Ticket::where('statut', 'nouveau')->count()
                            : 0;
                    @endphp
                    @if ($nbNouveaux > 0)
                        <span class="badge">{{ $nbNouveaux }}</span>
                    @endif
                </a>
            </li>
            @endif

            @if (auth()->user()->isAdmin() || auth()->user()->isTechnicien())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('interventions.*') ? 'active' : '' }}"
                        href="{{ route('interventions.index') }}" data-label="Interventions">
                        <i class="bi bi-wrench-adjustable-circle"></i><span>Interventions</span>
                    </a>
                </li>
            @endif

            @if (auth()->user()->isInternal())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                        href="{{ route('reports.index') }}" data-label="Rapports">
                        <i class="bi bi-bar-chart-line"></i><span>Rapports</span>
                    </a>
                </li>
            @endif

            @if (auth()->user()->isAdmin())
                <div class="nav-section-title">Administration</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                        href="{{ route('users.index') }}" data-label="Utilisateurs">
                        <i class="bi bi-people"></i><span>Utilisateurs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('agences.*') ? 'active' : '' }}"
                        href="{{ route('agences.index') }}" data-label="Agences">
                        <i class="bi bi-building"></i><span>Agences</span>
                    </a>
                </li>
            @endif

        </ul>

        <div class="sidebar-user">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
                <div style="flex:1;min-width:0;">
                    <div class="user-name text-truncate">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->role_label }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-left me-1"></i>Déconnexion
                </button>
            </form>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div id="main-content">

        <!-- TOPBAR -->
        <div id="topbar" class="d-flex align-items-center justify-content-between">

            <!-- Gauche : hamburger + titre -->
            <div class="d-flex align-items-center gap-2">
                <button id="sidebarToggle" aria-label="Menu" aria-expanded="false" aria-controls="sidebar">
                    <span class="hbar"></span>
                    <span class="hbar"></span>
                    <span class="hbar"></span>
                </button>
                <div>
                    <h6 class="mb-0">@yield('page-title', 'Tableau de bord')</h6>
                    <small>@yield('page-subtitle', '')</small>
                </div>
            </div>

            <!-- Droite -->
            <div class="d-flex align-items-center gap-2">

                @if (auth()->user()->isClient())
                    <a href="{{ route('tickets.create') }}" class="btn btn-sm btn-moov">
                        <i class="bi bi-plus-lg"></i><span class="btn-label">Nouvelle demande</span>
                    </a>
                @endif

                <!-- Cloche notifications -->
                <div class="position-relative" id="notif-wrapper">
                    <button class="btn btn-sm btn-light rounded-circle position-relative" id="notifBtn"
                        style="width:36px;height:36px;padding:0;" title="Notifications" aria-label="Notifications">
                        <i class="bi bi-bell" style="font-size:1.05rem;"></i>
                        <span id="notifBadge"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size:0.6rem;display:none;min-width:18px;padding:3px 5px;">0</span>
                    </button>
                    <div id="notifDropdown"
                        style="display:none;position:absolute;right:0;top:calc(100% + 8px);
                                width:340px;z-index:9999;border-radius:16px;overflow:hidden;
                                background:white;box-shadow:0 8px 32px rgba(0,0,0,0.13);">
                        <div
                            style="padding:13px 18px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;justify-content:space-between;">
                            <span style="font-weight:600;color:var(--moov-blue);font-size:0.9rem;">Notifications</span>
                            <button id="markAllReadBtn"
                                style="background:none;border:none;color:#999;font-size:0.76rem;cursor:pointer;padding:0;">Tout
                                marquer lu</button>
                        </div>
                        <div id="notifList" style="max-height:370px;overflow-y:auto;">
                            <div id="notifEmpty" class="text-center py-4 text-secondary small">
                                <i class="bi bi-bell-slash d-block mb-2" style="font-size:1.7rem;opacity:0.35;"></i>
                                Aucune notification
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Utilisateur → dropdown profil / déconnexion -->
                <div class="dropdown" id="user-dropdown-wrapper">
                    <button class="d-flex align-items-center gap-2 text-decoration-none bg-transparent border-0 p-0"
                            id="userDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false"
                            style="cursor:pointer;" title="Mon compte">
                        <div class="user-avatar-small"><i class="bi bi-person-fill"></i></div>
                        <div class="topbar-username d-none d-md-block" style="text-align:left;">
                            <div class="user-name-small">{{ auth()->user()->name }}</div>
                            <div class="user-agence">{{ auth()->user()->agence?->nom ?? '—' }}</div>
                        </div>
                        <i class="bi bi-chevron-down d-none d-md-inline" style="font-size:0.7rem;color:var(--moov-text-light);"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2"
                        style="border-radius:14px;min-width:190px;overflow:hidden;" aria-labelledby="userDropdownBtn">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('profile.show') }}">
                                <i class="bi bi-person-circle text-orange"></i> Mon profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- Alertes flash -->
        <div class="page-content pb-0">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2"
                    role="alert">
                    <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2"
                    role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><i class="bi bi-exclamation-triangle-fill me-1"></i>Erreurs de validation :</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        <!-- Contenu -->
        <div class="page-content">
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="page-footer">
            <i class="bi bi-shield-fill-check me-1" style="color:var(--moov-orange);"></i>
            &copy; {{ date('Y') }} Moov Africa CI &mdash; Système de Gestion des Interventions Techniques
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script>
        /* ============================================================
           HAMBURGER — SIDEBAR RESPONSIVE UNIVERSEL
           - Desktop (>991px) : toggle collapsed (icônes) / expanded
           - Mobile  (≤991px) : slide-in avec overlay
        ============================================================ */
        (function() {
            var toggle  = document.getElementById('sidebarToggle');
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            var body    = document.body;
            var MOBILE_BP = 991;
            var SK = 'sidebarCollapsed'; // clé localStorage

            if (!toggle || !sidebar || !overlay) return;

            /* ---------- helpers mobiles ---------- */
            function mobileOpen() {
                sidebar.classList.add('sidebar-open');
                toggle.classList.add('open');
                toggle.setAttribute('aria-expanded', 'true');
                overlay.classList.add('show');
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() { overlay.classList.add('visible'); });
                });
                body.style.overflow = 'hidden';
            }

            function mobileClose() {
                sidebar.classList.remove('sidebar-open');
                toggle.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                overlay.classList.remove('visible');
                setTimeout(function() { overlay.classList.remove('show'); }, 310);
                body.style.overflow = '';
            }

            /* ---------- helpers desktop ---------- */
            function desktopCollapse() {
                body.classList.add('sidebar-collapsed');
                toggle.classList.add('open');
                toggle.setAttribute('aria-expanded', 'false');
                try { localStorage.setItem(SK, '1'); } catch(e) {}
            }

            function desktopExpand() {
                body.classList.remove('sidebar-collapsed');
                toggle.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'true');
                try { localStorage.removeItem(SK); } catch(e) {}
            }

            function isMobile() { return window.innerWidth <= MOBILE_BP; }

            /* ---------- initialisation ---------- */
            // Restaurer l'état desktop depuis localStorage
            if (!isMobile()) {
                try {
                    if (localStorage.getItem(SK) === '1') desktopCollapse();
                } catch(e) {}
            }

            /* ---------- clic hamburger ---------- */
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                if (isMobile()) {
                    // Mobile : slide-in / slide-out
                    sidebar.classList.contains('sidebar-open') ? mobileClose() : mobileOpen();
                } else {
                    // Desktop : collapsed / expanded
                    body.classList.contains('sidebar-collapsed') ? desktopExpand() : desktopCollapse();
                }
            });

            /* ---------- overlay clic (mobile) ---------- */
            overlay.addEventListener('click', mobileClose);

            /* ---------- Echap (mobile) ---------- */
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isMobile() && sidebar.classList.contains('sidebar-open'))
                    mobileClose();
            });

            /* ---------- fermer menu mobile après clic lien ---------- */
            sidebar.querySelectorAll('.nav-link').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (isMobile()) setTimeout(mobileClose, 160);
                });
            });

            /* ---------- resize : nettoyer entre modes ---------- */
            var rt;
            window.addEventListener('resize', function() {
                clearTimeout(rt);
                rt = setTimeout(function() {
                    if (!isMobile()) {
                        // Passer en desktop : fermer l'overlay mobile proprement
                        mobileClose();
                    } else {
                        // Passer en mobile : supprimer le collapsed desktop
                        body.classList.remove('sidebar-collapsed');
                    }
                }, 120);
            });
        })();

        /* ============================================================
           FERMETURE AUTO DES ALERTES
        ============================================================ */
        document.querySelectorAll('.alert.fade.show').forEach(function(a) {
            setTimeout(function() {
                bootstrap.Alert.getOrCreateInstance(a).close();
            }, 5000);
        });

        /* ============================================================
           NOTIFICATIONS TEMPS RÉEL
        ============================================================ */
        (function() {
            var btn = document.getElementById('notifBtn');
            var dd = document.getElementById('notifDropdown');
            var badge = document.getElementById('notifBadge');
            var list = document.getElementById('notifList');
            var empty = document.getElementById('notifEmpty');
            var markAll = document.getElementById('markAllReadBtn');
            if (!btn) return;

            var dot = document.createElement('span');
            dot.id = 'notifDot';
            btn.style.position = 'relative';
            btn.appendChild(dot);

            var tw = document.createElement('div');
            tw.id = 'toast-container';
            document.body.appendChild(tw);

            var clrs = {
                primary: '#0d6efd',
                warning: '#ffc107',
                success: '#198754',
                secondary: '#6c757d',
                info: '#0dcaf0',
                danger: '#dc3545',
                orange: '#FF6B00'
            };
            var knownIds = new Set();
            var isOpen = false;

            function csrf() {
                return document.querySelector('meta[name="csrf-token"]').content;
            }

            function dismiss(t) {
                if (!t.parentNode) return;
                t.classList.add('hide');
                setTimeout(function() {
                    t.remove();
                }, 290);
            }

            function showToast(n) {
                var c = clrs[n.data.color] || '#FF6B00';
                var t = document.createElement('div');
                t.className = 'notif-toast';
                t.innerHTML = '<div class="t-icon" style="background:' + c + '18;"><i class="bi ' + (n.data.icon ||
                        'bi-bell') + '" style="color:' + c + ';font-size:.95rem;"></i></div>' +
                    '<div style="flex:1;min-width:0;"><div class="t-msg">' + (n.data.message || '') +
                    '</div><div class="t-time">' + n.created_at + '</div></div>' +
                    '<button class="t-close" title="Fermer">\u2715</button>';
                t.addEventListener('click', function(e) {
                    if (e.target.classList.contains('t-close')) return;
                    dismiss(t);
                    markRead(n.id, n.data.url);
                });
                t.querySelector('.t-close').addEventListener('click', function() {
                    dismiss(t);
                });
                tw.appendChild(t);
                setTimeout(function() {
                    dismiss(t);
                }, 5500);
            }

            function markRead(id, url) {
                fetch('/notifications/' + id + '/read', {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrf()
                        }
                    })
                    .then(function() {
                        if (url && url !== '#') window.location.href = url;
                        else fetchNotifs();
                    });
            }

            function ringBell() {
                btn.classList.remove('ringing');
                void btn.offsetWidth;
                btn.classList.add('ringing');
                setTimeout(function() {
                    btn.classList.remove('ringing');
                }, 750);
            }

            function updateBadge(count) {
                if (count > 0) {
                    var v = count > 9 ? '9+' : String(count);
                    if (badge.textContent !== v) {
                        badge.textContent = v;
                        badge.classList.remove('pop');
                        void badge.offsetWidth;
                        badge.classList.add('pop');
                    }
                    badge.style.display = '';
                    dot.style.display = '';
                } else {
                    badge.style.display = 'none';
                    dot.style.display = 'none';
                }
            }

            function renderList(notifs) {
                if (!notifs.length) {
                    list.innerHTML = '';
                    empty.style.display = '';
                    return;
                }
                empty.style.display = 'none';
                list.innerHTML = notifs.map(function(n) {
                    var c = clrs[n.data.color] || '#888';
                    var u = !n.read_at;
                    return '<div class="notif-item" data-id="' + n.id + '" data-url="' + (n.data.url || '#') +
                        '" data-u="' + (u ? 1 : 0) + '"' +
                        ' style="display:flex;gap:11px;padding:13px 18px;cursor:pointer;background:' + (u ?
                            'rgba(255,107,0,0.05)' : '#fff') +
                        ';border-bottom:1px solid #f5f5f5;transition:background .15s;">' +
                        '<div style="width:34px;height:34px;border-radius:9px;flex-shrink:0;background:' + c +
                        '18;display:flex;align-items:center;justify-content:center;">' +
                        '<i class="bi ' + (n.data.icon || 'bi-bell') + '" style="color:' + c +
                        ';font-size:.95rem;"></i></div>' +
                        '<div style="flex:1;min-width:0;"><div style="font-size:.81rem;font-weight:' + (u ?
                            600 : 500) +
                        ';color:#2C3E50;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">' +
                        (n.data.message || '') + '</div>' +
                        '<div style="font-size:.69rem;color:#bbb;margin-top:2px;">' + n.created_at +
                        '</div></div>' +
                        (u ? '<div style="width:8px;height:8px;border-radius:50%;background:var(--moov-orange);flex-shrink:0;margin-top:7px;animation:pDot 1.6s infinite;"></div>' :
                            '') +
                        '</div>';
                }).join('');

                list.querySelectorAll('.notif-item').forEach(function(el) {
                    var u = el.dataset.u === '1';
                    el.addEventListener('mouseenter', function() {
                        el.style.background = u ? 'rgba(255,107,0,0.09)' : '#f8f9fa';
                    });
                    el.addEventListener('mouseleave', function() {
                        el.style.background = u ? 'rgba(255,107,0,0.05)' : '#fff';
                    });
                    el.addEventListener('click', function() {
                        markRead(this.dataset.id, this.dataset.url);
                    });
                });
            }

            function fetchNotifs() {
                fetch('/notifications')
                    .then(function(r) {
                        return r.json();
                    })
                    .then(function(data) {
                        var notifs = data.notifications || [];
                        var count = data.unread_count || 0;
                        if (knownIds.size === 0) {
                            notifs.forEach(function(n) {
                                knownIds.add(n.id);
                            });
                        } else {
                            var news = notifs.filter(function(n) {
                                return !knownIds.has(n.id) && !n.read_at;
                            });
                            news.forEach(function(n) {
                                knownIds.add(n.id);
                                showToast(n);
                            });
                            if (news.length) ringBell();
                        }
                        updateBadge(count);
                        if (isOpen) renderList(notifs);
                    })
                    .catch(function() {});
            }

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                isOpen = !isOpen;
                if (isOpen) {
                    dd.style.display = 'block';
                    dd.style.animation = 'none';
                    void dd.offsetWidth;
                    dd.style.animation = '';
                    fetchNotifs();
                } else {
                    dd.style.display = 'none';
                }
            });

            document.addEventListener('click', function() {
                if (isOpen) {
                    isOpen = false;
                    dd.style.display = 'none';
                }
            });
            dd.addEventListener('click', function(e) {
                e.stopPropagation();
            });

            markAll.addEventListener('click', function() {
                fetch('/notifications/read-all', {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrf()
                        }
                    })
                    .then(function() {
                        fetchNotifs();
                    });
            });

            fetchNotifs();
            setInterval(fetchNotifs, 10000);
        })();
    </script>

    @stack('scripts')

</body>

</html>
