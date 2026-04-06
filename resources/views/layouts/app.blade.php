<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Talentia - Plateforme de Personal Branding</title>

    <!-- Fonts: Cormorant Garamond (display) + DM Sans (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            /* Core Palette */
            --tl-primary: #0a0a0f;
            --tl-accent: #9c2920;
            --tl-accent-soft: rgba(156, 41, 32, 0.12);
            --tl-accent-hover: #9c2920;
            --tl-surface: rgba(18, 18, 24, 0.92);
            --tl-surface-elevated: rgba(26, 26, 36, 0.98);
            
            /* Artistic Tokens */
            --art-ink: #08080c;
            --art-chalk: #f5f3ef;
            --art-chalk-dim: rgba(245, 243, 239, 0.6);
            --art-chalk-muted: rgba(245, 243, 239, 0.35);
            --art-rust: #9c2920;
            --art-rust-dim: rgba(156, 41, 32, 0.08);
            --art-rust-glow: rgba(156, 41, 32, 0.25);
            --art-line: rgba(245, 243, 239, 0.06);
            --art-line-strong: rgba(245, 243, 239, 0.12);
            
            /* Effects */
            --shadow-ambient: 0 30px 80px rgba(0, 0, 0, 0.5);
            --shadow-card: 0 8px 32px rgba(0, 0, 0, 0.4);
            --shadow-glow: 0 0 60px rgba(156, 41, 32, 0.15);
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            --transition-fast: all 0.2s ease;
            
            /* Grain texture */
            --grain: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        }

        *, *::before, *::after { 
            box-sizing: border-box; 
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            background: var(--art-ink);
            color: var(--art-chalk);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
            line-height: 1.6;
        }

        /* === BACKGROUND LAYERS === */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: 
                radial-gradient(ellipse 120% 80% at 0% 0%, rgba(201, 162, 39, 0.06) 0%, transparent 50%),
                radial-gradient(ellipse 80% 60% at 100% 100%, rgba(201, 162, 39, 0.04) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(26, 26, 36, 0.5) 0%, transparent 80%);
            pointer-events: none;
            z-index: 0;
        }

        /* Architectural grid lines */
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(90deg, var(--art-line) 1px, transparent 1px),
                linear-gradient(180deg, var(--art-line) 1px, transparent 1px);
            background-size: 120px 120px;
            mask-image: 
                linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, transparent 60%),
                linear-gradient(to right, rgba(0,0,0,0.2) 0%, transparent 40%);
            mask-composite: intersect;
            -webkit-mask-composite: source-in;
            pointer-events: none;
            z-index: 0;
        }

        /* Decorative vertical accent line */
        .page-accent-line {
            position: fixed;
            left: 4rem;
            top: 0;
            bottom: 0;
            width: 1px;
            background: linear-gradient(
                to bottom,
                transparent 0%,
                var(--art-rust) 15%,
                var(--art-rust) 85%,
                transparent 100%
            );
            opacity: 0.3;
            z-index: 1;
            pointer-events: none;
        }

        .page-accent-line::before {
            content: "";
            position: absolute;
            top: 20%;
            left: -3px;
            width: 7px;
            height: 7px;
            background: var(--art-rust);
            border-radius: 50%;
            box-shadow: 0 0 20px var(--art-rust);
        }

        main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 2;
        }

        /* =========================================
           TYPOGRAPHY - Editorial & Refined
        ========================================= */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            color: var(--art-chalk);
            font-weight: 400;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        h1 {
            font-size: clamp(2.8rem, 6vw + 1rem, 5rem);
            font-weight: 300;
            letter-spacing: -0.03em;
        }

        h1 em, h2 em, h3 em {
            font-style: italic;
            color: var(--art-rust);
        }

        h2 { 
            font-size: clamp(2rem, 3vw + 1rem, 3.2rem); 
        }

        h3 { 
            font-size: clamp(1.4rem, 2vw + 0.5rem, 1.8rem); 
        }

        p {
            color: var(--art-chalk-dim);
            font-size: 1rem;
            line-height: 1.8;
            font-weight: 300;
        }

        .lead {
            font-size: 1.15rem;
            color: var(--art-chalk-dim);
            font-weight: 300;
            line-height: 1.85;
        }

        /* =========================================
           NAVBAR - Sophisticated Glass Header
        ========================================= */
        .navbar {
            background: rgba(8, 8, 12, 0.75);
            backdrop-filter: blur(40px) saturate(180%);
            -webkit-backdrop-filter: blur(40px) saturate(180%);
            border-bottom: 1px solid var(--art-line-strong);
            padding: 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            transition: var(--transition-smooth);
        }

        .navbar::before {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                var(--art-rust) 20%, 
                var(--art-rust) 80%, 
                transparent 100%
            );
            opacity: 0.4;
        }

        .navbar.scrolled {
            background: rgba(8, 8, 12, 0.95);
            box-shadow: var(--shadow-ambient);
        }

        .navbar > .container {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .navbar-brand {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-weight: 500;
            font-size: 1.5rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--art-chalk) !important;
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            transition: var(--transition-fast);
        }

        .navbar-brand:hover {
            color: var(--art-rust) !important;
        }

        .logo-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 6px;
            border: 1px solid var(--art-rust);
            background: var(--art-rust-dim);
            color: var(--art-rust);
            font-size: 1rem;
            box-shadow: var(--shadow-glow);
            transition: var(--transition-smooth);
        }

        .navbar-brand:hover .logo-pill {
            background: var(--art-rust);
            color: var(--art-ink);
            transform: rotate(-5deg) scale(1.05);
        }

        /* Nav Links */
        .nav-link {
            position: relative;
            color: var(--art-chalk-muted) !important;
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            font-size: 0.75rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            padding: 0.6rem 1rem !important;
            margin: 0 0.15rem;
            transition: var(--transition-fast);
            text-decoration: none;
        }

        .nav-link::before {
            content: "";
            position: absolute;
            left: 1rem;
            right: 1rem;
            bottom: 0.3rem;
            height: 1px;
            background: var(--art-rust);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--art-chalk) !important;
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            transform: scaleX(1);
        }

        .nav-link.active {
            font-weight: 500;
        }

        .navbar-toggler {
            border: 1px solid var(--art-line-strong) !important;
            border-radius: 6px;
            padding: 0.4rem 0.8rem;
            color: var(--art-chalk);
            background: transparent;
            transition: var(--transition-fast);
        }

        .navbar-toggler:hover {
            border-color: var(--art-rust) !important;
            background: var(--art-rust-dim);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px var(--art-rust-glow);
        }

        /* =========================================
           BUTTONS - Premium & Tactile
        ========================================= */
        .btn {
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            font-size: 0.75rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 0.85rem 2rem;
            border-radius: 4px;
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--art-rust) 0%, #9c2920 100%);
            border: none;
            color: var(--art-ink);
            box-shadow: 
                0 4px 20px rgba(201, 162, 39, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.15);
        }

        .btn-primary::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 12px 40px rgba(201, 162, 39, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            color: var(--art-ink);
        }

        .btn-primary:hover::before {
            opacity: 1;
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid var(--art-line-strong);
            color: var(--art-chalk);
            background: transparent;
        }

        .btn-outline::before {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--art-rust);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .btn-outline:hover {
            border-color: var(--art-rust);
            color: var(--art-ink);
            transform: translateY(-2px);
        }

        .btn-outline:hover::before {
            opacity: 1;
        }

        .btn-ghost {
            background: transparent;
            border: none;
            color: var(--art-chalk-dim);
            padding: 0.5rem 0.75rem;
            letter-spacing: 0.08em;
        }

        .btn-ghost:hover {
            color: var(--art-rust);
        }

        .btn-link {
            background: none;
            border: none;
            color: var(--art-chalk-dim);
            font-weight: 400;
            letter-spacing: 0.06em;
            text-transform: none;
            font-size: 0.9rem;
            padding: 0.5rem 0;
        }

        .btn-link:hover {
            color: var(--art-rust);
        }

        /* =========================================
           CARDS - Elevated Glass Surfaces
        ========================================= */
        .card {
            border-radius: 8px;
            border: 1px solid var(--art-line-strong);
            background: var(--tl-surface);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            box-shadow: var(--shadow-card);
            transition: var(--transition-smooth);
            overflow: hidden;
            position: relative;
        }

        /* Decorative corner accent */
        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--art-rust-dim) 0%, transparent 60%);
            pointer-events: none;
            z-index: 1;
        }

        .card::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 1px;
            height: 0;
            background: var(--art-rust);
            transition: height 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card:hover::after {
            height: 100%;
        }

        .card-header {
            background: rgba(245, 243, 239, 0.02);
            border-bottom: 1px solid var(--art-line);
            padding: 1.25rem 1.5rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--art-chalk-muted);
        }

        .card-body {
            padding: 1.75rem 1.5rem;
            position: relative;
            z-index: 2;
        }

        .card-hover {
            cursor: pointer;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            border-color: rgba(201, 162, 39, 0.3);
            box-shadow: 
                var(--shadow-ambient),
                0 0 0 1px rgba(201, 162, 39, 0.15);
        }

        /* =========================================
           FORM INPUTS - Refined & Accessible
        ========================================= */
        .form-control,
        .form-select {
            border-radius: 4px;
            border: 1px solid var(--art-line-strong);
            padding: 0.9rem 1.1rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 300;
            transition: var(--transition-smooth);
            background: rgba(18, 18, 24, 0.8);
            color: var(--art-chalk);
        }

        .form-control::placeholder {
            color: var(--art-chalk-muted);
        }

        .form-control:focus,
        .form-select:focus {
            background: rgba(18, 18, 24, 0.95);
            border-color: var(--art-rust);
            box-shadow: 
                0 0 0 4px var(--art-rust-dim),
                0 8px 30px rgba(0, 0, 0, 0.3);
            color: var(--art-chalk);
            outline: none;
        }

        .form-label {
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--art-chalk-muted);
            margin-bottom: 0.6rem;
            display: block;
        }

        /* =========================================
           UTILITIES & BADGES
        ========================================= */
        .badge {
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            font-size: 0.65rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.4em 1em;
            border-radius: 3px;
        }

        .bg-light-accent {
            background: var(--art-rust-dim);
            color: var(--art-rust);
            border: 1px solid rgba(201, 162, 39, 0.25);
        }

        .text-accent {
            color: var(--art-rust) !important;
        }

        .pill-soft {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.4rem 1rem;
            border-radius: 100px;
            background: var(--art-rust-dim);
            border: 1px solid rgba(201, 162, 39, 0.2);
            color: var(--art-chalk-dim);
            font-size: 0.75rem;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 0.04em;
        }

        /* =========================================
           FOOTER - Sophisticated & Minimal
        ========================================= */
        footer {
            background: rgba(8, 8, 12, 0.98);
            border-top: 1px solid var(--art-line-strong);
            padding: 5rem 0 2.5rem;
            margin-top: auto;
            position: relative;
            z-index: 2;
        }

        /* Decorative top line */
        footer::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                var(--art-rust) 30%, 
                var(--art-rust) 70%, 
                transparent 100%
            );
            opacity: 0.5;
        }

        /* Large decorative letter */
        footer::after {
            content: "T";
            position: absolute;
            bottom: -3rem;
            right: 3rem;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 18rem;
            font-weight: 300;
            color: rgba(245, 243, 239, 0.015);
            pointer-events: none;
            line-height: 1;
            letter-spacing: -0.05em;
        }

        footer p {
            font-size: 0.9rem;
            font-weight: 300;
        }

        footer h6 {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--art-chalk-muted);
            margin-bottom: 1.25rem;
        }

        .footer-link {
            color: var(--art-chalk-muted);
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 300;
            transition: var(--transition-fast);
            letter-spacing: 0.02em;
            display: inline-block;
        }

        .footer-link:hover {
            color: var(--art-rust);
            transform: translateX(4px);
        }

        .footer-link::before {
            content: "";
            display: inline-block;
            width: 0;
            height: 1px;
            background: var(--art-rust);
            margin-right: 0;
            vertical-align: middle;
            transition: var(--transition-fast);
        }

        .footer-link:hover::before {
            width: 12px;
            margin-right: 8px;
        }

        /* Footer separator */
        footer .border-top {
            border-top-color: var(--art-line-strong) !important;
            padding-top: 2rem;
            margin-top: 1rem;
        }

        /* =========================================
           SOCIAL ICONS
        ========================================= */
        .social-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 1px solid var(--art-line-strong);
            color: var(--art-chalk-muted);
            background: transparent;
            transition: var(--transition-smooth);
            font-size: 1rem;
        }

        .social-icon:hover {
            border-color: var(--art-rust);
            color: var(--art-ink);
            background: var(--art-rust);
            box-shadow: var(--shadow-glow);
            transform: translateY(-3px) rotate(-5deg);
        }

        /* =========================================
           ANIMATIONS
        ========================================= */
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(20px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        @keyframes slideIn {
            from { 
                opacity: 0; 
                transform: translateX(-20px); 
            }
            to { 
                opacity: 1; 
                transform: translateX(0); 
            }
        }

        .animate-fade {
            animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        main > * {
            animation: fadeIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
            animation-delay: 0.1s;
        }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* =========================================
           PRINT STYLES
        ========================================= */
        @media print {
            .no-print { display: none !important; }
            body {
                background: white;
                color: black;
            }
            .card {
                border: 1px solid #ddd;
                box-shadow: none;
                background: white;
            }
            .navbar, footer { display: none !important; }
        }

        /* =========================================
           RESPONSIVE DESIGN
        ========================================= */
        @media (max-width: 992px) {
            .navbar {
                background: rgba(8, 8, 12, 0.98) !important;
            }

            .navbar-collapse {
                background: var(--tl-surface-elevated);
                border: 1px solid var(--art-line-strong);
                border-radius: 8px;
                padding: 1rem 1.25rem 1.25rem;
                margin-top: 0.75rem;
                box-shadow: var(--shadow-ambient);
            }

            .nav-link {
                padding: 0.75rem 0.5rem !important;
                margin: 0;
            }

            .nav-link::before {
                left: 0.5rem;
                right: auto;
                width: 0;
                transition: width 0.3s ease;
            }

            .nav-link:hover::before,
            .nav-link.active::before {
                width: 20px;
                transform: none;
            }

            .page-accent-line {
                left: 1.5rem;
                opacity: 0.2;
            }
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2.4rem;
            }

            footer::after {
                font-size: 10rem;
                right: 1rem;
            }

            .page-accent-line {
                display: none;
            }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 2rem;
            }

            .btn {
                padding: 0.75rem 1.5rem;
                font-size: 0.7rem;
            }

            .navbar-brand {
                font-size: 1.25rem;
                letter-spacing: 0.15em;
            }

            .logo-pill {
                width: 32px;
                height: 32px;
            }

            footer {
                padding: 3rem 0 2rem;
            }

            footer::after {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Decorative accent line -->
    <div class="page-accent-line no-print" aria-hidden="true"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg no-print">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="logo-pill">
                    <i class="bi bi-layers-fill"></i>
                </span>
                <span>Talentia</span>
            </a>
            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-3"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-1 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('features') ? 'active' : '' }}" href="{{ route('features') }}">Fonctionnalités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact.index') ? 'active' : '' }}" href="{{ route('contact.index') }}">Contact</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-link">Connexion</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Commencer
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">
                                <i class="bi bi-speedometer2"></i>
                                Supervision
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-outline">
                                <i class="bi bi-grid"></i>
                                Mon Espace
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-ghost text-danger">
                                <i class="bi bi-box-arrow-right"></i>
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="no-print">
        <div class="container">
            <div class="row g-5 mb-5">
                <!-- Brand Column -->
                <div class="col-lg-4 col-md-6">
                    <a class="navbar-brand d-inline-flex align-items-center gap-2 mb-4" href="{{ route('home') }}">
                        <span class="logo-pill">
                            <i class="bi bi-layers-fill"></i>
                        </span>
                        <span>Talentia</span>
                    </a>
                    <p class="pe-lg-4 mb-4">
                        Votre image professionnelle, fluide, élégante et percutante.
                        Construisez votre Personal Branding en toute simplicité avec une interface de niveau 2026.
                    </p>
                    <span class="pill-soft">
                        <span class="badge bg-light-accent">Nouveau</span>
                        Expérience UI pensée pour les talents.
                    </span>
                </div>

                <!-- Platform Links -->
                <div class="col-lg-2 col-md-3 col-6 offset-lg-2">
                    <h6>Plateforme</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3">
                        <li><a href="{{ route('home') }}" class="footer-link">Modèles</a></li>
                        <li><a href="{{ route('features') }}" class="footer-link">Fonctionnalités</a></li>
                        <li><a href="{{ route('login') }}" class="footer-link">Connexion</a></li>
                    </ul>
                </div>

                <!-- Resources Links -->
                <div class="col-lg-2 col-md-3 col-6">
                    <h6>Ressources</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3">
                        <li><a href="{{ route('about') }}" class="footer-link">À propos</a></li>
                        <li><a href="{{ route('contact.index') }}" class="footer-link">Contact</a></li>
                        <li><a href="#" class="footer-link">Aide & Support</a></li>
                    </ul>
                </div>

                <!-- Legal Links -->
                <div class="col-lg-2 col-md-3 col-6">
                    <h6>Légal</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3">
                        <li><a href="#" class="footer-link">Confidentialité</a></li>
                        <li><a href="#" class="footer-link">Conditions</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-4 border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="mb-0 small" style="color: var(--art-chalk-muted); font-family: 'DM Sans', sans-serif; font-weight: 300; letter-spacing: 0.04em;">
                    &copy; {{ date('Y') }} Talentia. Piloté par SANDWIDI Talouta.
                </p>
                <div class="d-flex gap-3">
                    <a href="#" class="social-icon" aria-label="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="#" class="social-icon" aria-label="GitHub">
                        <i class="bi bi-github"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    
    <!-- Scroll Effects -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nav = document.querySelector('.navbar');
            
            // Navbar scroll effect
            function handleScroll() {
                if (!nav) return;
                if (window.scrollY > 20) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            }

            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll(); // Initial check

            // Smooth reveal on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.card, section').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</body>
</html>
