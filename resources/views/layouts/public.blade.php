<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description ?? 'Talentia — Plateforme SaaS de Personal Branding' }}">
    <title>{{ $title ?? 'Talentia' }} — Personal Branding</title>

    {{-- Fonts: Cormorant Garamond (display) + DM Sans (corps) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- PWA Manifest --}}
    <link rel="manifest" href="/manifest.json">

    <style>
        /* =========================================================
           VARIABLES & BASE
        ========================================================= */
        :root {
            --ink:        #07070c;
            --chalk:      #f0ede8;
            --rust:       #b83228;
            --rust-dim:   rgba(184, 50, 40, 0.12);
            --rust-glow:  rgba(184, 50, 40, 0.28);
            --line:       rgba(240, 237, 232, 0.07);
            --line-s:     rgba(240, 237, 232, 0.14);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html { background-color: var(--ink); }

        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            background-color: var(--ink);
            background-image:
                /* grain SVG */
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='180' height='180' filter='url(%23n)' opacity='0.055'/%3E%3C/svg%3E"),
                /* halo gauche froid */
                radial-gradient(ellipse 70% 45% at -5% 5%, rgba(30, 60, 160, 0.18), transparent),
                /* halo droit chaud */
                radial-gradient(ellipse 55% 35% at 105% 95%, rgba(184, 50, 40, 0.10), transparent);
            color: var(--chalk);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Grille architecturale de fond */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: repeating-linear-gradient(
                90deg,
                var(--line) 0px, var(--line) 1px,
                transparent 1px, transparent 72px
            );
            mask-image: radial-gradient(ellipse 80% 60% at top, rgba(0,0,0,0.5), transparent 75%);
            pointer-events: none;
            z-index: 0;
        }

        /* Filet vertical gauche */
        body::after {
            content: "";
            position: fixed;
            top: 0; left: 3.2rem;
            width: 1px; height: 100vh;
            background: linear-gradient(to bottom, transparent 0%, var(--line-s) 15%, var(--line-s) 85%, transparent 100%);
            pointer-events: none;
            z-index: 0;
        }

        /* =========================================================
           TYPOGRAPHIE GLOBALE
        ========================================================= */
        h1, h2, h3, h4, h5, h6,
        .font-display {
            font-family: 'Cormorant Garamond', Georgia, serif !important;
        }

        /* =========================================================
           CURSEUR PERSONNALISÉ — cercle encre & point rouille
        ========================================================= */
        #cursor-dot {
            width: 6px !important;
            height: 6px !important;
            background: var(--rust) !important;
            border-radius: 50%;
            mix-blend-mode: normal;
            box-shadow: 0 0 10px var(--rust-glow);
        }

        #cursor-ring {
            width: 34px !important;
            height: 34px !important;
            border: 1px solid var(--line-s) !important;
            border-radius: 50% !important;
            background: transparent !important;
            transition: border-color 0.2s ease, transform 0.2s ease !important;
        }

        #cursor-ring.scale-150 {
            border-color: rgba(184, 50, 40, 0.5) !important;
            transform: scale(1.6) !important;
            background: transparent !important;
        }

        /* =========================================================
           NAVBAR
        ========================================================= */
        #main-navbar {
            border-bottom: 1px solid transparent;
            transition: background 0.4s ease, border-color 0.4s ease;
        }

        #main-navbar.scrolled-state {
            background: rgba(7, 7, 12, 0.94) !important;
            backdrop-filter: blur(28px) !important;
            border-bottom-color: var(--line-s) !important;
        }

        /* Filet rouille en haut de la navbar */
        #main-navbar::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, var(--rust), rgba(184,50,40,0) 55%);
            opacity: 0.55;
        }

        /* Logo — typographie éditoriale */
        .nav-logo-text {
            font-family: 'Cormorant Garamond', Georgia, serif !important;
            font-size: 1.55rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.14em !important;
            text-transform: uppercase !important;
        }

        /* Icone logo — carré encré */
        .nav-logo-icon {
            width: 30px; height: 30px;
            border: 1px solid var(--rust);
            border-radius: 3px;
            background: var(--rust-dim);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 14px var(--rust-glow);
        }

        /* Liens nav */
        .nav-link-art {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.76rem;
            font-weight: 400;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(240, 237, 232, 0.45);
            padding: 0.5rem 0.85rem;
            position: relative;
            transition: color 0.2s ease;
            border-radius: 2px;
        }

        .nav-link-art:hover,
        .nav-link-art.active {
            color: var(--chalk);
        }

        /* Soulignement glissant */
        .nav-link-art::after {
            content: "";
            position: absolute;
            bottom: 2px; left: 0.85rem; right: 0.85rem;
            height: 1px;
            background: var(--rust);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.25s ease;
        }

        .nav-link-art:hover::after,
        .nav-link-art.active::after {
            transform: scaleX(1);
        }

        /* Bouton CTA principal — style encre */
        .btn-art-primary {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.76rem;
            font-weight: 500;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 0.65rem 1.6rem;
            border-radius: 2px;
            border: 1px solid var(--rust);
            background: var(--rust);
            color: var(--chalk);
            box-shadow: 0 10px 32px var(--rust-glow);
            transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            position: relative;
            overflow: hidden;
        }

        .btn-art-primary:hover {
            background: #9c2920;
            border-color: #9c2920;
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(184, 50, 40, 0.5);
            color: var(--chalk);
            text-decoration: none;
        }

        /* Bouton secondaire — contour */
        .btn-art-outline {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.76rem;
            font-weight: 400;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.62rem 1.4rem;
            border-radius: 2px;
            border: 1px solid var(--line-s);
            background: transparent;
            color: rgba(240, 237, 232, 0.55);
            transition: border-color 0.2s ease, color 0.2s ease, background 0.2s ease;
        }

        .btn-art-outline:hover {
            border-color: rgba(240, 237, 232, 0.35);
            color: var(--chalk);
            background: rgba(240, 237, 232, 0.04);
            text-decoration: none;
        }

        /* Avatar dashboard */
        .nav-avatar {
            border: 1px solid var(--line-s);
            border-radius: 3px;
            padding: 0.3rem 0.9rem 0.3rem 0.4rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: transparent;
            transition: border-color 0.2s ease, background 0.2s ease;
            text-decoration: none;
        }

        .nav-avatar:hover {
            background: rgba(240, 237, 232, 0.04);
            border-color: rgba(240, 237, 232, 0.22);
        }

        .nav-avatar-letter {
            width: 26px; height: 26px;
            border-radius: 2px;
            border: 1px solid var(--rust);
            background: var(--rust-dim);
            color: var(--rust);
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Hamburger mobile */
        .hamburger-btn {
            width: 38px; height: 38px;
            border: 1px solid var(--line-s);
            border-radius: 2px;
            background: transparent;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: border-color 0.2s ease;
            cursor: pointer;
        }

        .hamburger-btn:hover { border-color: rgba(240,237,232,0.28); }

        .hamburger-btn span {
            display: block;
            width: 18px; height: 1.5px;
            background: rgba(240, 237, 232, 0.75);
            transform-origin: center;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }

        /* Menu mobile */
        .mobile-menu {
            background: rgba(7, 7, 12, 0.97);
            backdrop-filter: blur(28px);
            border-bottom: 1px solid var(--line-s);
        }

        .mobile-link {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.75rem 1rem;
            border-radius: 2px;
            color: rgba(240, 237, 232, 0.5);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: color 0.2s ease, background 0.2s ease;
            text-decoration: none;
        }

        .mobile-link:hover,
        .mobile-link.active {
            color: var(--chalk);
            background: rgba(240, 237, 232, 0.04);
        }

        .mobile-link.active {
            border: 1px solid var(--line-s);
            color: var(--rust);
        }

        /* =========================================================
           FOOTER
        ========================================================= */
        footer {
            background: rgba(4, 4, 8, 0.98);
            border-top: 1px solid var(--line-s);
            position: relative;
            overflow: hidden;
        }

        /* Filet rouille en haut du footer */
        footer::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, var(--rust), rgba(184,50,40,0) 50%);
            opacity: 0.5;
        }

        /* Grande lettre fantôme */
        footer::after {
            content: "T";
            position: absolute;
            bottom: -3rem; right: 1rem;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 16rem;
            font-weight: 700;
            color: rgba(240, 237, 232, 0.018);
            pointer-events: none;
            line-height: 1;
            letter-spacing: -0.05em;
        }

        /* Orbe décoratif footer — supprimé car couleur or remplacée */
        .footer-orb {
            background: radial-gradient(ellipse, rgba(184, 50, 40, 0.05) 0%, transparent 70%) !important;
        }

        /* Titres colonnes footer */
        .footer-col-title {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.68rem;
            font-weight: 500;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(240, 237, 232, 0.25);
            margin-bottom: 1.25rem;
            display: block;
        }

        /* Liens footer */
        .footer-link-art {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 300;
            color: rgba(240, 237, 232, 0.38);
            display: flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-link-art:hover { color: var(--chalk); }

        /* Trait glissant sur les liens footer */
        .footer-link-art .link-dash {
            display: inline-block;
            width: 0; height: 1px;
            background: var(--rust);
            transition: width 0.22s ease;
            flex-shrink: 0;
        }

        .footer-link-art:hover .link-dash { width: 8px; }

        /* Icônes sociales footer */
        .social-art {
            width: 34px; height: 34px;
            border-radius: 2px;
            border: 1px solid var(--line-s);
            background: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: rgba(240, 237, 232, 0.35);
            transition: border-color 0.2s ease, color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
            text-decoration: none;
        }

        .social-art:hover {
            border-color: var(--rust);
            color: var(--chalk);
            background: var(--rust-dim);
            box-shadow: 0 0 18px var(--rust-glow);
            transform: translateY(-2px);
        }

        /* =========================================================
           ANIMATIONS
        ========================================================= */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        nav, main, footer {
            animation: fadeUp 0.45s ease both;
        }

        main   { animation-delay: 0.08s; }
        footer { animation-delay: 0.04s; }

        /* =========================================================
           RESPONSIVE
        ========================================================= */
        @media (max-width: 640px) {
            body::after { display: none; }
        }
    </style>
</head>
<body>
    {{-- Curseur personnalisé --}}
    <div id="cursor-dot"  class="fixed pointer-events-none z-50"></div>
    <div id="cursor-ring" class="fixed pointer-events-none z-50"></div>

    {{-- ======================================================
         NAVBAR
    ====================================================== --}}
    <nav id="main-navbar"
         class="fixed top-0 inset-x-0 z-50"
         x-data="{ open: false, scrolled: false }"
         x-init="
             window.addEventListener('scroll', () => {
                 scrolled = window.scrollY > 50;
                 $el.classList.toggle('scrolled-state', scrolled);
             }, { passive: true });
         ">

        <div class="max-w-7xl mx-auto px-5 lg:px-8">
            <div class="flex items-center justify-between" style="height:66px;">

                {{-- LOGO --}}
                <a href="{{ url('/') }}"
                   class="flex items-center gap-3 group flex-shrink-0"
                   style="text-decoration:none;">
                    <span class="nav-logo-icon group-hover:box-shadow-rust" style="transition: box-shadow 0.2s ease;">
                        {{-- Petit "T" gravé --}}
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <line x1="7" y1="1" x2="7" y2="13" stroke="#b83228" stroke-width="1.5"/>
                            <line x1="1" y1="4" x2="13" y2="4" stroke="#b83228" stroke-width="1.2" opacity="0.6"/>
                        </svg>
                    </span>
                    <span class="nav-logo-text" style="color: var(--chalk);">
                        Talentia
                    </span>
                </a>

                {{-- LIENS DESKTOP --}}
                <div class="hidden md:flex items-center gap-1">
                    @php
                        $links = [
                            ['route' => 'home',          'label' => 'Accueil'],
                            ['route' => 'features',      'label' => 'Fonctionnalités'],
                            ['route' => 'about',         'label' => 'À propos'],
                            ['route' => 'contact.index', 'label' => 'Contact'],
                        ];
                    @endphp
                    @foreach($links as $link)
                        @php $active = request()->routeIs($link['route']); @endphp
                        <a href="{{ $link['route'] === 'home' ? url('/') : route($link['route']) }}"
                           class="nav-link-art {{ $active ? 'active' : '' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>

                {{-- CTA DESKTOP --}}
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="nav-avatar">
                            <span class="nav-avatar-letter">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span style="font-family:'DM Sans',sans-serif; font-size:0.8rem; letter-spacing:0.08em; color:rgba(240,237,232,0.6);">
                                Dashboard
                            </span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-art-outline">
                            Se connecter
                        </a>
                        <a href="{{ route('login') }}" class="btn-art-primary">
                            Commencer
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endauth
                </div>

                {{-- HAMBURGER MOBILE --}}
                <button @click="open = !open" class="hamburger-btn md:hidden">
                    <span :style="open ? 'transform:rotate(45deg) translate(4px,4.5px)' : ''"></span>
                    <span :style="open ? 'opacity:0; transform:scaleX(0)' : ''"></span>
                    <span :style="open ? 'transform:rotate(-45deg) translate(4px,-4.5px)' : ''"></span>
                </button>
            </div>
        </div>

        {{-- MENU MOBILE --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="mobile-menu absolute inset-x-0 top-[66px] md:hidden">
            <div class="max-w-7xl mx-auto px-5 py-5 flex flex-col gap-1">
                @foreach($links as $link)
                    <a href="{{ route($link['route']) }}"
                       @click="open = false"
                       class="mobile-link {{ request()->routeIs($link['route']) ? 'active' : '' }}">
                        {{ $link['label'] }}
                        @if(request()->routeIs($link['route']))
                            <span style="width:5px;height:5px;border-radius:50%;background:var(--rust);display:inline-block;"></span>
                        @endif
                    </a>
                @endforeach

                <div style="padding-top:1rem;margin-top:0.5rem;border-top:1px solid var(--line-s);display:flex;flex-direction:column;gap:0.6rem;">
                    <a href="{{ route('login') }}" class="btn-art-outline" style="text-align:center;justify-content:center;">
                        Se connecter
                    </a>
                    <a href="{{ route('login') }}" class="btn-art-primary" style="justify-content:center;">
                        Commencer gratuitement
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- ======================================================
         CONTENU PRINCIPAL
    ====================================================== --}}
    <main>
        @yield('content')
    </main>

    {{-- ======================================================
         FOOTER
    ====================================================== --}}
    <footer>
        {{-- Orbe décoratif --}}
        <div class="footer-orb absolute bottom-0 left-1/2 -translate-x-1/2
                    w-[480px] h-[160px] rounded-full pointer-events-none"
             style="filter:blur(35px);">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 lg:px-8 pt-16 pb-8">

            {{-- GRID PRINCIPAL --}}
            <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:2.5rem 2rem; margin-bottom:3.5rem;">
                <style>
                    @media(min-width:768px){
                        .footer-grid { grid-template-columns: 2fr 1fr 1fr 1fr !important; }
                    }
                </style>

                {{-- Colonne Brand --}}
                <div style="grid-column:span 2;">
                    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1.25rem;">
                        <span class="nav-logo-icon">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <line x1="7" y1="1" x2="7" y2="13" stroke="#b83228" stroke-width="1.5"/>
                                <line x1="1" y1="4" x2="13" y2="4" stroke="#b83228" stroke-width="1.2" opacity="0.6"/>
                            </svg>
                        </span>
                        <span class="nav-logo-text" style="color:var(--chalk);">Talentia</span>
                    </div>

                    <p style="font-family:'DM Sans',sans-serif;font-weight:300;font-size:0.875rem;line-height:1.8;color:rgba(240,237,232,0.32);max-width:240px;margin-bottom:1.25rem;">
                        Votre image professionnelle,<br>
                        construite une fois.<br>
                        Utilisée partout.
                    </p>

                    <div style="display:flex;gap:0.5rem;">
                        @php
                            $socials = [
                                ['label' => 'LinkedIn', 'svg' => '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>'],
                                ['label' => 'GitHub',   'svg' => '<path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/>'],
                            ];
                        @endphp
                        @foreach($socials as $social)
                            <a href="#" aria-label="{{ $social['label'] }}" class="social-art">
                                <svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 24 24">
                                    {!! $social['svg'] !!}
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Colonne Produit --}}
                <div>
                    <span class="footer-col-title">Produit</span>
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.7rem;">
                        @foreach([
                            ['route'=>'features', 'label'=>'Fonctionnalités'],
                            ['route'=>'home',     'label'=>'Templates'],
                            ['route'=>'login',    'label'=>'Tarifs'],
                            ['route'=>'about',    'label'=>'Roadmap'],
                        ] as $item)
                            <li>
                                <a href="{{ $item['route'] === 'home' ? url('/') : route($item['route']) }}"
                                   class="footer-link-art">
                                    <span class="link-dash"></span>
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Colonne Entreprise --}}
                <div>
                    <span class="footer-col-title">Entreprise</span>
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.7rem;">
                        @foreach([
                            ['route'=>'about',         'label'=>'À propos'],
                            ['route'=>'contact.index', 'label'=>'Contact'],
                            ['route'=>'home',          'label'=>'Blog'],
                            ['route'=>'home',          'label'=>'Presse'],
                        ] as $item)
                            <li>
                                <a href="{{ route($item['route']) }}" class="footer-link-art">
                                    <span class="link-dash"></span>
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Colonne Légal --}}
                <div>
                    <span class="footer-col-title">Légal</span>
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.7rem;">
                        @foreach(['CGU','Confidentialité','Cookies','Mentions légales'] as $label)
                            <li>
                                <a href="#" class="footer-link-art">
                                    <span class="link-dash"></span>
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- BARRE BOTTOM --}}
            <div style="padding-top:1.5rem;border-top:1px solid var(--line);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;">
                <div style="display:flex;align-items:center;gap:1.5rem;">
                    <p style="margin:0;font-family:'DM Sans',sans-serif;font-weight:300;font-size:0.75rem;color:rgba(240,237,232,0.22);letter-spacing:0.04em;">
                        © {{ date('Y') }} Talentia. Tous droits réservés.
                    </p>
                    <span style="display:none;width:1px;height:10px;background:var(--line-s);"></span>
                    <p style="margin:0;font-family:'DM Sans',sans-serif;font-weight:300;font-size:0.75rem;color:rgba(240,237,232,0.16);letter-spacing:0.03em;display:none;"
                       class="sm-show">
                        L2 MIAGE · Univ. de Ouagadougou
                    </p>
                </div>

                <p style="margin:0;font-family:'DM Sans',sans-serif;font-weight:300;font-size:0.75rem;color:rgba(240,237,232,0.22);letter-spacing:0.04em;display:flex;align-items:center;gap:0.4rem;">
                    Fait avec
                    <span style="color:var(--rust);font-size:0.85rem;">♥</span>
                    au Burkina Faso
                    <span style="font-size:0.95rem;">🇧🇫</span>
                </p>
            </div>
        </div>
    </footer>

    {{-- ======================================================
         CURSEUR JS
    ====================================================== --}}
    <script>
        const dot  = document.getElementById('cursor-dot');
        const ring = document.getElementById('cursor-ring');
        let ringX = 0, ringY = 0;

        document.addEventListener('mousemove', (e) => {
            dot.style.left  = (e.clientX - 3) + 'px';
            dot.style.top   = (e.clientY - 3) + 'px';
            ringX += (e.clientX - 17 - ringX) * 0.1;
            ringY += (e.clientY - 17 - ringY) * 0.1;
        });

        requestAnimationFrame(function animate() {
            ring.style.left = ringX + 'px';
            ring.style.top  = ringY + 'px';
            requestAnimationFrame(animate);
        });

        document.querySelectorAll('a, button').forEach(el => {
            el.addEventListener('mouseenter', () => ring.classList.add('scale-150'));
            el.addEventListener('mouseleave', () => ring.classList.remove('scale-150'));
        });
    </script>
</body>
</html>