@extends('layouts.app')

@section('content')

<style>
    /* =========================================================
       VARIABLES LOCALES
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

    /* =========================================================
       PAGE WRAPPER
    ========================================================= */
    .contact-page {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
    }

    /* Grille architecturale globale */
    .contact-page::before {
        content: "";
        position: fixed;
        inset: 0;
        background-image:
            linear-gradient(90deg, var(--line) 1px, transparent 1px),
            linear-gradient(180deg, var(--line) 1px, transparent 1px);
        background-size: 80px 80px;
        mask-image: radial-gradient(ellipse 80% 60% at 50% 30%, rgba(0,0,0,0.4), transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    /* Halos lumineux ambiants */
    .contact-page::after {
        content: "";
        position: fixed;
        inset: -50%;
        background:
            radial-gradient(ellipse 40% 35% at 15% 20%, rgba(30, 60, 160, 0.12), transparent 60%),
            radial-gradient(ellipse 35% 30% at 85% 75%, rgba(184, 50, 40, 0.08), transparent 55%),
            radial-gradient(ellipse 50% 40% at 50% 100%, rgba(184, 50, 40, 0.06), transparent 50%);
        pointer-events: none;
        z-index: 0;
    }

    /* =========================================================
       HERO — CONTACT
    ========================================================= */
    .contact-hero {
        position: relative;
        padding: 8rem 0 5rem;
        z-index: 1;
    }

    .contact-hero-inner {
        display: flex;
        align-items: flex-start;
        gap: 4rem;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    /* Ligne verticale décorative */
    .contact-hero-accent {
        position: relative;
        width: 1px;
        min-height: 280px;
        background: linear-gradient(180deg, var(--rust) 0%, rgba(184, 50, 40, 0) 100%);
        flex-shrink: 0;
    }

    .contact-hero-accent::before {
        content: "";
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--rust);
        box-shadow: 0 0 20px var(--rust-glow), 0 0 40px var(--rust-glow);
    }

    .contact-hero-accent::after {
        content: "";
        position: absolute;
        top: 9px;
        left: 50%;
        transform: translateX(-50%);
        width: 1px;
        height: 60px;
        background: var(--rust);
        opacity: 0.6;
    }

    .contact-hero-content {
        flex: 1;
        padding-top: 0.5rem;
    }

    /* Eyebrow */
    .contact-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.4rem 1.2rem;
        border-radius: 2px;
        border: 1px solid var(--line-s);
        background: rgba(10, 10, 15, 0.6);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: rgba(240, 237, 232, 0.5);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.7rem;
        font-weight: 500;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        margin-bottom: 2rem;
    }

    .contact-eyebrow-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--rust);
        box-shadow: 0 0 10px var(--rust-glow);
        animation: pulse-dot 2.4s ease-in-out infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.75); }
    }

    .contact-hero-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 300 !important;
        font-size: clamp(3.2rem, 7vw + 1rem, 5.5rem) !important;
        letter-spacing: -0.04em !important;
        line-height: 1 !important;
        color: var(--chalk) !important;
        margin: 0 0 1.5rem 0;
    }

    .contact-hero-title em {
        font-style: italic;
        color: var(--rust);
    }

    .contact-hero-sub {
        max-width: 480px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 300;
        font-size: 1.05rem;
        line-height: 1.85;
        color: rgba(240, 237, 232, 0.45);
        margin: 0;
    }

    /* Stats row */
    .contact-stats {
        display: flex;
        gap: 3rem;
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid var(--line);
    }

    .contact-stat {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .contact-stat-value {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 600;
        font-size: 2rem;
        letter-spacing: -0.02em;
        color: var(--chalk);
        line-height: 1;
    }

    .contact-stat-value span {
        color: var(--rust);
    }

    .contact-stat-label {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.72rem;
        font-weight: 400;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: rgba(240, 237, 232, 0.35);
    }

    /* =========================================================
       SECTION FORMULAIRE + INFOS
    ========================================================= */
    .contact-section {
        position: relative;
        padding: 4rem 0 8rem;
        z-index: 1;
    }

    /* Lettre fantome decorative */
    .contact-watermark {
        position: absolute;
        top: -8rem;
        right: -4rem;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 28rem;
        font-weight: 700;
        line-height: 1;
        color: rgba(240, 237, 232, 0.015);
        pointer-events: none;
        letter-spacing: -0.05em;
        z-index: 0;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 3rem;
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 2rem;
        position: relative;
        z-index: 1;
    }

    /* =========================================================
       CARTE FORMULAIRE
    ========================================================= */
    .contact-form-card {
        position: relative;
        border-radius: 4px;
        border: 1px solid var(--line-s);
        background: rgba(10, 10, 15, 0.75);
        backdrop-filter: blur(30px);
        -webkit-backdrop-filter: blur(30px);
        box-shadow:
            0 50px 100px rgba(0, 0, 0, 0.5),
            0 20px 40px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(240, 237, 232, 0.04);
        padding: 2.8rem;
        overflow: hidden;
    }

    /* Filet rouille en haut */
    .contact-form-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--rust), rgba(184, 50, 40, 0.3) 50%, transparent 100%);
    }

    /* Coin decoratif */
    .contact-form-card::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 120px;
        height: 120px;
        background: linear-gradient(225deg, rgba(184, 50, 40, 0.08) 0%, transparent 60%);
        pointer-events: none;
    }

    /* Header formulaire */
    .contact-form-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1.5rem;
        margin-bottom: 2.2rem;
        padding-bottom: 1.8rem;
        border-bottom: 1px solid var(--line);
    }

    .contact-form-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 500 !important;
        font-size: 1.75rem !important;
        letter-spacing: -0.02em !important;
        color: var(--chalk) !important;
        margin: 0 0 0.5rem 0;
    }

    .contact-form-desc {
        font-family: 'DM Sans', sans-serif;
        font-weight: 300;
        font-size: 0.88rem;
        color: rgba(240, 237, 232, 0.4);
        margin: 0;
        line-height: 1.6;
    }

    /* Pill statut */
    .contact-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 1rem;
        border-radius: 2px;
        border: 1px solid rgba(74, 222, 128, 0.2);
        background: rgba(74, 222, 128, 0.06);
        color: rgba(74, 222, 128, 0.8);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.68rem;
        font-weight: 500;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .contact-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 8px rgba(74, 222, 128, 0.6);
        animation: pulse-dot 2s ease-in-out infinite;
    }

    /* Alertes */
    .contact-alert {
        border-radius: 3px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        font-weight: 400;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .contact-alert-success {
        border: 1px solid rgba(74, 222, 128, 0.25);
        background: rgba(74, 222, 128, 0.08);
        color: rgba(187, 247, 208, 0.9);
    }

    .contact-alert-error {
        border: 1px solid rgba(248, 113, 113, 0.25);
        background: rgba(248, 113, 113, 0.08);
        color: rgba(254, 202, 202, 0.9);
    }

    .contact-alert-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .contact-alert ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .contact-alert li {
        margin-bottom: 0.25rem;
    }

    /* Form group */
    .contact-form-group {
        margin-bottom: 1.5rem;
    }

    .contact-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }

    .contact-label {
        display: block;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.7rem;
        font-weight: 500;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(240, 237, 232, 0.45);
        margin-bottom: 0.6rem;
    }

    .contact-label-required {
        color: var(--rust);
        margin-left: 0.2rem;
    }

    .contact-input,
    .contact-textarea {
        width: 100%;
        border-radius: 3px;
        border: 1px solid var(--line-s);
        background: rgba(7, 7, 12, 0.6);
        color: var(--chalk);
        font-family: 'DM Sans', sans-serif;
        font-weight: 400;
        font-size: 0.95rem;
        padding: 0.85rem 1.1rem;
        transition: all 0.25s ease;
    }

    .contact-input::placeholder,
    .contact-textarea::placeholder {
        color: rgba(240, 237, 232, 0.22);
    }

    .contact-input:focus,
    .contact-textarea:focus {
        outline: none;
        background: rgba(7, 7, 12, 0.9);
        border-color: var(--rust);
        box-shadow: 0 0 0 4px var(--rust-dim), 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .contact-textarea {
        resize: none;
        min-height: 140px;
    }

    /* Bouton envoi */
    .contact-submit-btn {
        position: relative;
        width: 100%;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        padding: 1rem 2rem;
        border-radius: 3px;
        border: none;
        background: linear-gradient(135deg, var(--rust) 0%, #9c2920 100%);
        color: var(--chalk);
        box-shadow:
            0 15px 40px rgba(184, 50, 40, 0.35),
            0 5px 15px rgba(184, 50, 40, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        cursor: pointer;
        overflow: hidden;
        transition: all 0.3s ease;
        margin-top: 0.5rem;
    }

    .contact-submit-btn::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .contact-submit-btn:hover {
        transform: translateY(-3px);
        box-shadow:
            0 20px 50px rgba(184, 50, 40, 0.45),
            0 8px 20px rgba(184, 50, 40, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.15);
    }

    .contact-submit-btn:hover::before {
        opacity: 1;
    }

    .contact-submit-btn:active {
        transform: translateY(-1px);
    }

    .contact-submit-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    /* =========================================================
       SIDEBAR INFOS
    ========================================================= */
    .contact-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .contact-info-card {
        position: relative;
        border-radius: 4px;
        border: 1px solid var(--line-s);
        background: rgba(10, 10, 15, 0.6);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        padding: 1.8rem;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
        overflow: hidden;
        transition: all 0.35s ease;
    }

    .contact-info-card:hover {
        border-color: rgba(240, 237, 232, 0.18);
        transform: translateY(-4px);
        box-shadow: 0 35px 80px rgba(0, 0, 0, 0.45);
    }

    /* Accent line */
    .contact-info-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 3px;
        height: 100%;
        background: linear-gradient(180deg, var(--rust), transparent);
        opacity: 0;
        transition: opacity 0.35s ease;
    }

    .contact-info-card:hover::before {
        opacity: 1;
    }

    /* Corner decoration */
    .contact-info-card::after {
        content: "";
        position: absolute;
        bottom: 0;
        right: 0;
        width: 60px;
        height: 60px;
        background: linear-gradient(315deg, rgba(184, 50, 40, 0.06) 0%, transparent 60%);
        pointer-events: none;
    }

    .contact-info-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .contact-info-icon {
        width: 48px;
        height: 48px;
        border-radius: 3px;
        border: 1px solid rgba(184, 50, 40, 0.4);
        background: var(--rust-dim);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rust);
        flex-shrink: 0;
        font-size: 1.15rem;
        box-shadow: 0 0 25px var(--rust-glow);
        transition: all 0.3s ease;
    }

    .contact-info-card:hover .contact-info-icon {
        background: rgba(184, 50, 40, 0.2);
        box-shadow: 0 0 35px var(--rust-glow);
    }

    .contact-info-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 600 !important;
        font-size: 1.25rem !important;
        letter-spacing: -0.01em !important;
        color: var(--chalk) !important;
        margin: 0;
    }

    .contact-info-text {
        font-family: 'DM Sans', sans-serif;
        font-weight: 300;
        font-size: 0.9rem;
        line-height: 1.8;
        color: rgba(240, 237, 232, 0.45);
        margin: 0;
    }

    .contact-info-text a {
        color: var(--chalk);
        text-decoration: none;
        border-bottom: 1px solid var(--rust);
        padding-bottom: 1px;
        transition: all 0.2s ease;
    }

    .contact-info-text a:hover {
        color: var(--rust);
        border-bottom-color: transparent;
    }

    /* Badge chip */
    .contact-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.9rem;
        border-radius: 2px;
        border: 1px solid var(--line);
        background: rgba(240, 237, 232, 0.03);
        color: rgba(240, 237, 232, 0.4);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.7rem;
        font-weight: 400;
        letter-spacing: 0.08em;
        margin-top: 1rem;
    }

    .contact-chip svg {
        color: var(--rust);
    }

    /* Horaires card special */
    .contact-hours-grid {
        display: grid;
        gap: 0.6rem;
        margin-top: 0.5rem;
    }

    .contact-hours-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--line);
    }

    .contact-hours-row:last-child {
        border-bottom: none;
    }

    .contact-hours-day {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        font-weight: 400;
        color: rgba(240, 237, 232, 0.5);
    }

    .contact-hours-time {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--chalk);
    }

    .contact-hours-time.closed {
        color: rgba(240, 237, 232, 0.3);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */
    @media (max-width: 991.98px) {
        .contact-hero {
            padding: 5rem 0 3rem;
        }

        .contact-hero-inner {
            flex-direction: column;
            gap: 2rem;
        }

        .contact-hero-accent {
            width: 100%;
            min-height: auto;
            height: 1px;
            background: linear-gradient(90deg, var(--rust) 0%, rgba(184, 50, 40, 0) 100%);
        }

        .contact-hero-accent::before {
            top: 50%;
            left: 0;
            transform: translateY(-50%);
        }

        .contact-hero-accent::after {
            display: none;
        }

        .contact-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .contact-form-card {
            padding: 2rem 1.5rem;
        }

        .contact-form-row {
            grid-template-columns: 1fr;
        }

        .contact-stats {
            gap: 2rem;
        }
    }

    @media (max-width: 575.98px) {
        .contact-hero-title {
            font-size: 2.5rem !important;
        }

        .contact-form-header {
            flex-direction: column;
            gap: 1rem;
        }

        .contact-stats {
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .contact-stat {
            flex: 1;
            min-width: 100px;
        }
    }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce) {
        .contact-eyebrow-dot,
        .contact-status-dot {
            animation: none;
        }

        .contact-info-card,
        .contact-submit-btn {
            transition: none;
        }
    }
</style>

<div class="contact-page">

    {{-- ══════════════════════════════════════════
         HERO — CONTACT
    ══════════════════════════════════════════ --}}
    <section class="contact-hero">
        <div class="contact-hero-inner">

            <div class="contact-hero-accent"></div>

            <div class="contact-hero-content">
                <span class="contact-eyebrow">
                    <span class="contact-eyebrow-dot"></span>
                    Support & Assistance
                </span>

                <h1 class="contact-hero-title">
                    Parlons de votre <em>projet</em>
                </h1>

                <p class="contact-hero-sub">
                    Une question, un retour ou un besoin d'assistance ? 
                    Notre equipe est a votre ecoute pour vous accompagner dans la creation de documents professionnels exceptionnels.
                </p>

                <div class="contact-stats">
                    <div class="contact-stat">
                        <div class="contact-stat-value">&lt;24<span>h</span></div>
                        <div class="contact-stat-label">Temps de reponse</div>
                    </div>
                    <div class="contact-stat">
                        <div class="contact-stat-value">98<span>%</span></div>
                        <div class="contact-stat-label">Satisfaction client</div>
                    </div>
                    <div class="contact-stat">
                        <div class="contact-stat-value">24<span>/7</span></div>
                        <div class="contact-stat-label">Disponibilite</div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════════════════════════════
         SECTION FORMULAIRE + INFOS
    ══════════════════════════════════════════ --}}
    <section class="contact-section">
        <div class="contact-watermark">C</div>

        <div class="contact-grid">

            {{-- Colonne formulaire --}}
            <div class="contact-form-card">

                <div class="contact-form-header">
                    <div>
                        <h2 class="contact-form-title">Envoyez-nous un message</h2>
                        <p class="contact-form-desc">
                            Partagez un bug, une idee de fonctionnalite ou une simple question.
                        </p>
                    </div>
                    <span class="contact-status-pill">
                        <span class="contact-status-dot"></span>
                        En ligne
                    </span>
                </div>

                @if(session('success'))
                    <div class="contact-alert contact-alert-success">
                        <svg class="contact-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="contact-alert contact-alert-error">
                        <svg class="contact-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf

                    <div class="contact-form-row contact-form-group">
                        <div>
                            <label class="contact-label">
                                Nom complet
                                <span class="contact-label-required">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   class="contact-input"
                                   value="{{ old('name') }}" 
                                   placeholder="SANDWIDI Talouta" 
                                   required>
                        </div>
                        <div>
                            <label class="contact-label">
                                Adresse email
                                <span class="contact-label-required">*</span>
                            </label>
                            <input type="email" 
                                   name="email" 
                                   class="contact-input"
                                   value="{{ old('email') }}" 
                                   placeholder="talentia@exemple.com" 
                                   required>
                        </div>
                    </div>

                    <div class="contact-form-group">
                        <label class="contact-label">
                            Sujet
                            <span class="contact-label-required">*</span>
                        </label>
                        <input type="text" 
                               name="subject" 
                               class="contact-input"
                               value="{{ old('subject') }}" 
                               placeholder="Comment pouvons-nous vous aider ?" 
                               required>
                    </div>

                    <div class="contact-form-group">
                        <label class="contact-label">
                            Message
                            <span class="contact-label-required">*</span>
                        </label>
                        <textarea name="message" 
                                  class="contact-textarea"
                                  placeholder="Decrivez votre besoin en detail..." 
                                  required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="contact-submit-btn">
                        <span class="contact-submit-content">
                            Envoyer le message
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"/>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                        </span>
                    </button>
                </form>

            </div>

            {{-- Colonne infos --}}
            <div class="contact-sidebar">

                {{-- Localisation --}}
                <div class="contact-info-card">
                    <div class="contact-info-header">
                        <div class="contact-info-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <h3 class="contact-info-title">Localisation</h3>
                    </div>
                    <p class="contact-info-text">
                        Ouagadougou, Burkina Faso<br>
                        Universite de Ouagadougou
                    </p>
                </div>

                {{-- Email --}}
                <div class="contact-info-card">
                    <div class="contact-info-header">
                        <div class="contact-info-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <h3 class="contact-info-title">Email</h3>
                    </div>
                    <p class="contact-info-text">
                        <a href="mailto:contact@talentia.bf">contact@talentia.bf</a><br>
                        <a href="mailto:support@talentia.bf">support@talentia.bf</a>
                    </p>
                    <span class="contact-chip">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        Canal recommande pour le support
                    </span>
                </div>

                {{-- Horaires --}}
                <div class="contact-info-card">
                    <div class="contact-info-header">
                        <div class="contact-info-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </div>
                        <h3 class="contact-info-title">Horaires</h3>
                    </div>
                    <div class="contact-hours-grid">
                        <div class="contact-hours-row">
                            <span class="contact-hours-day">Lundi - Vendredi</span>
                            <span class="contact-hours-time">08h00 - 18h00</span>
                        </div>
                        <div class="contact-hours-row">
                            <span class="contact-hours-day">Samedi</span>
                            <span class="contact-hours-time">09h00 - 14h00</span>
                        </div>
                        <div class="contact-hours-row">
                            <span class="contact-hours-day">Dimanche</span>
                            <span class="contact-hours-time closed">Ferme</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

</div>

@endsection
