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
       HERO — SECTION À PROPOS
    ========================================================= */
    .about-hero {
        position: relative;
        padding: 7rem 0 5rem;
        overflow: hidden;
        border-bottom: 1px solid rgba(240, 237, 232, 0.13);
    }

    /* Halo de fond */
    .about-hero::before {
        content: "";
        position: absolute;
        inset: -40% -20%;
        background:
            radial-gradient(ellipse 55% 40% at 10% 0%, rgba(30, 60, 160, 0.18), transparent),
            radial-gradient(ellipse 45% 35% at 90% 5%,  rgba(184, 50, 40, 0.1),  transparent);
        pointer-events: none;
        z-index: 0;
    }

    /* Grille architecturale légère */
    .about-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: repeating-linear-gradient(
            90deg,
            rgba(240, 237, 232, 0.07) 0px, rgba(240, 237, 232, 0.07) 1px,
            transparent 1px, transparent 72px
        );
        mask-image: radial-gradient(ellipse 70% 80% at center, rgba(0, 0, 0, 0.5), transparent 75%);
        pointer-events: none;
        z-index: 0;
    }

    .about-hero .container { position: relative; z-index: 1; }

    /* Étiquette chapeau */
    .about-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.32rem 1rem;
        border-radius: 2px;
        border: 1px solid rgba(240, 237, 232, 0.13);
        background: rgba(10, 10, 15, 0.7);
        color: rgba(240, 237, 232, 0.45);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.72rem;
        font-weight: 400;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        margin-bottom: 1.8rem;
    }

    .about-eyebrow-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--rust);
        box-shadow: 0 0 8px rgba(184, 50, 40, 0.25);
        animation: pulse-dot 2.4s ease-in-out infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1;   transform: scale(1); }
        50%       { opacity: 0.5; transform: scale(0.75); }
    }

    /* Titre hero */
    .about-hero-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 300 !important;
        font-size: clamp(2.8rem, 6vw + 1rem, 5rem) !important;
        letter-spacing: -0.04em !important;
        line-height: 1.05 !important;
        color: var(--chalk) !important;
        margin-bottom: 1.5rem;
    }

    /* Trait décoratif sous le titre */
    .about-title-rule {
        display: block;
        width: 2.5rem;
        height: 1px;
        background: var(--rust);
        margin: 1.2rem auto 1.5rem;
        opacity: 0.7;
    }

    /* Sous-titre */
    .about-hero-sub {
        max-width: 28rem;
        margin: 0 auto;
        font-family: 'DM Sans', sans-serif;
        font-weight: 300;
        font-size: 1rem;
        line-height: 1.8;
        color: rgba(240, 237, 232, 0.42);
    }

    /* =========================================================
       SECTION FONDATEUR
    ========================================================= */
    .about-founder {
        position: relative;
        padding: 6rem 0;
        overflow: hidden;
    }

    /* Filet vertical décoratif */
    .about-founder::before {
        content: "";
        position: absolute;
        top: 0; bottom: 0;
        left: 50%;
        width: 1px;
        background: linear-gradient(to bottom, transparent, rgba(240, 237, 232, 0.07) 20%, rgba(240, 237, 232, 0.07) 80%, transparent);
        pointer-events: none;
        z-index: 0;
    }

    /* Grande lettre fantôme */
    .about-founder::after {
        content: "S";
        position: absolute;
        top: -2rem; right: -1rem;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 18rem;
        font-weight: 700;
        line-height: 1;
        color: rgba(240, 237, 232, 0.018);
        pointer-events: none;
        letter-spacing: -0.05em;
    }

    /* Carte profil */
    .about-profile-card {
        position: relative;
        border-radius: 3px;
        border: 1px solid rgba(240, 237, 232, 0.13);
        background: rgba(10, 10, 15, 0.82);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        box-shadow:
            0 40px 100px rgba(0, 0, 0, 0.6),
            inset 0 1px 0 rgba(240, 237, 232, 0.05);
        overflow: hidden;
        padding: 2.8rem 3rem;
        z-index: 1;
    }

    /* Coin rouille décoratif */
    .about-profile-card::before {
        content: "";
        position: absolute;
        top: 0; right: 0;
        width: 80px; height: 80px;
        background: linear-gradient(225deg, rgba(184, 50, 40, 0.15) 0%, transparent 55%);
        pointer-events: none;
    }

    /* Filet rouille en haut de la carte */
    .about-profile-card::after {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 1px;
        background: linear-gradient(90deg, var(--rust), rgba(184, 50, 40, 0) 60%);
        opacity: 0.5;
    }

    /* Avatar — monogramme éditorial */
    .about-avatar-shell {
        width: 110px;
        height: 110px;
        border-radius: 3px;
        border: 1px solid var(--rust);
        background: rgba(184, 50, 40, 0.12);
        margin: 0 auto 1.4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        box-shadow: 0 0 32px rgba(184, 50, 40, 0.25), inset 0 1px 0 rgba(240, 237, 232, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        overflow: hidden;
    }

    .about-avatar-shell::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 30% 20%, rgba(240, 237, 232, 0.06), transparent 60%);
        pointer-events: none;
    }

    .about-avatar-shell:hover {
        transform: translateY(-4px);
        box-shadow: 0 0 48px rgba(184, 50, 40, 0.4);
    }

    .about-avatar-initial {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 3rem;
        font-weight: 600;
        color: var(--rust);
        line-height: 1;
        letter-spacing: -0.02em;
        position: relative;
        z-index: 1;
    }

    /* Badge rôle */
    .about-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.28rem 0.85rem;
        border-radius: 2px;
        border: 1px solid rgba(240, 237, 232, 0.12);
        background: rgba(240, 237, 232, 0.04);
        color: rgba(240, 237, 232, 0.45);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.7rem;
        font-weight: 400;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        margin-bottom: 1.1rem;
    }

    /* Point vert statut */
    .about-badge-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 6px rgba(74, 222, 128, 0.5);
    }

    /* Nom fondateur */
    .about-name {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 600 !important;
        font-size: 2.1rem !important;
        letter-spacing: -0.02em !important;
        line-height: 1.1 !important;
        color: var(--chalk) !important;
        margin-bottom: 0.4rem;
    }

    /* Trait sous le nom */
    .about-name-rule {
        display: block;
        width: 1.8rem;
        height: 1px;
        background: var(--rust);
        opacity: 0.6;
        margin: 0.8rem 0 1.4rem;
    }

    /* Bio texte */
    .about-bio {
        font-family: 'DM Sans', sans-serif;
        font-weight: 300;
        font-size: 0.94rem;
        line-height: 1.85;
        color: rgba(240, 237, 232, 0.45);
    }

    .about-bio strong {
        color: rgba(240, 237, 232, 0.75);
        font-weight: 500;
    }

    /* Tags compétences */
    .about-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 1.8rem;
    }

    .about-tag {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 2px;
        border: 1px solid rgba(240, 237, 232, 0.13);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.72rem;
        font-weight: 400;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: rgba(240, 237, 232, 0.35);
        transition: border-color 0.2s ease, color 0.2s ease;
    }

    .about-tag:hover {
        border-color: var(--rust);
        color: rgba(240, 237, 232, 0.65);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */
    @media (max-width: 767.98px) {
        .about-hero { padding: 5rem 0 3.5rem; }
        .about-profile-card { padding: 2rem 1.5rem; }
        .about-name { font-size: 1.7rem !important; }
        .about-name-rule { margin: 0.7rem auto 1.2rem; }
        .text-md-start .about-name-rule { margin-left: 0; }
    }
</style>

{{-- ══════════════════════════════════════════
     HERO — À PROPOS
══════════════════════════════════════════ --}}
<section class="about-hero">
    <div class="container text-center">

        <div class="mb-4">
            <span class="about-eyebrow">
                <span class="about-eyebrow-dot"></span>
                Derrière Talentia
            </span>
        </div>

        <h1 class="about-hero-title">
            À propos de nous
        </h1>

        <span class="about-title-rule"></span>

        <p class="about-hero-sub">
            Simplifier la création de documents professionnels avec une interface élégante et performante, pensée pour les talents modernes.
        </p>

    </div>
</section>

{{-- ══════════════════════════════════════════
     SECTION FONDATEUR
══════════════════════════════════════════ --}}
<section class="about-founder">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">

                <div class="about-profile-card">
                    <div class="row align-items-center g-4 g-md-5">

                        {{-- Avatar --}}
                        <div class="col-md-4 text-center">
                            <div class="about-avatar-shell">
                                <span class="about-avatar-initial">ST</span>
                            </div>
                        </div>

                        {{-- Infos --}}
                        <div class="col-md-8 text-center text-md-start ps-md-4">

                            <span class="about-badge">
                                <span class="about-badge-dot"></span>
                                Fondateur &amp; Développeur
                            </span>

                            <h3 class="about-name">SANDWIDI Talouta</h3>
                            <span class="about-name-rule"></span>

                            <p class="about-bio mb-0">
                                En tant que développeur junior, j'ai conçu <strong>Talentia</strong> pour répondre à un besoin clair : créer des documents de Personal Branding sans friction.<br><br>
                                Le projet met l'accent sur l'<strong>UX/UI</strong>, la rapidité, et une architecture <strong>Laravel</strong> robuste. Fini les interfaces surchargées, place à l'essentiel&nbsp;: une expérience fluide qui produit des résultats professionnels.
                            </p>

                            <div class="about-tags">
                                <span class="about-tag">Laravel</span>
                                <span class="about-tag">UX / UI</span>
                                <span class="about-tag">Personal Branding</span>
                                <span class="about-tag">Full‑Stack</span>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection