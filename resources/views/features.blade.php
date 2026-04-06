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
       HERO — FONCTIONNALITÉS
    ========================================================= */
    .features-hero {
        position: relative;
        padding: 7rem 0 5rem;
        border-bottom: 1px solid rgba(240, 237, 232, 0.13);
        overflow: hidden;
    }

    .features-hero::before {
        content: "";
        position: absolute;
        inset: -40% -20%;
        background:
            radial-gradient(ellipse 55% 40% at 10% 0%, rgba(30, 60, 160, 0.17), transparent),
            radial-gradient(ellipse 45% 35% at 90% 5%,  rgba(184, 50, 40, 0.09), transparent);
        pointer-events: none;
        z-index: 0;
    }

    .features-hero::after {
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

    .features-hero .container { position: relative; z-index: 1; }

    /* Étiquette chapeau */
    .features-eyebrow {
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

    .features-eyebrow-dot {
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

    .features-hero-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 300 !important;
        font-size: clamp(2.6rem, 5.5vw + 1rem, 4.6rem) !important;
        letter-spacing: -0.04em !important;
        line-height: 1.05 !important;
        color: var(--chalk) !important;
        margin-bottom: 0;
    }

    /* Accent italique sur un mot */
    .features-hero-title em {
        font-style: italic;
        color: var(--rust);
        font-weight: 300;
    }

    .features-title-rule {
        display: block;
        width: 2.5rem;
        height: 1px;
        background: var(--rust);
        margin: 1.2rem auto 1.5rem;
        opacity: 0.65;
    }

    .features-hero-sub {
        max-width: 28rem;
        margin: 0 auto;
        font-family: 'DM Sans', sans-serif;
        font-weight: 300;
        font-size: 1rem;
        line-height: 1.8;
        color: rgba(240, 237, 232, 0.4);
    }

    /* =========================================================
       SECTION GRILLE — FEATURES
    ========================================================= */
    .features-grid-section {
        position: relative;
        padding: 6rem 0;
        overflow: hidden;
    }

    /* Lettre fantôme */
    .features-grid-section::after {
        content: "F";
        position: absolute;
        top: -3rem; right: -1rem;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 18rem;
        font-weight: 700;
        line-height: 1;
        color: rgba(240, 237, 232, 0.018);
        pointer-events: none;
        letter-spacing: -0.05em;
    }

    /* =========================================================
       CARTES FONCTIONNALITÉS
    ========================================================= */
    .feature-card {
        position: relative;
        border-radius: 3px;
        border: 1px solid rgba(240, 237, 232, 0.13);
        background: rgba(10, 10, 15, 0.78);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
        padding: 2rem 1.8rem;
        height: 100%;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    /* Numéro d'ordre en filigrane */
    .feature-card-num {
        position: absolute;
        top: 1rem; right: 1.2rem;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 4rem;
        font-weight: 700;
        line-height: 1;
        color: rgba(240, 237, 232, 0.04);
        pointer-events: none;
        letter-spacing: -0.05em;
    }

    /* Filet rouille en haut */
    .feature-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 1px;
        background: linear-gradient(90deg, var(--rust), rgba(184, 50, 40, 0) 55%);
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .feature-card:hover {
        transform: translateY(-6px);
        border-color: rgba(240, 237, 232, 0.2);
        box-shadow: 0 32px 80px rgba(0, 0, 0, 0.6);
    }

    .feature-card:hover::before { opacity: 0.6; }

    /* Icône — carré encré */
    .feature-icon-shell {
        width: 50px;
        height: 50px;
        border-radius: 2px;
        border: 1px solid var(--rust);
        background: rgba(184, 50, 40, 0.12);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--rust);
        font-size: 1.2rem;
        box-shadow: 0 0 20px rgba(184, 50, 40, 0.25);
        margin-bottom: 1.4rem;
        transition: background 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        z-index: 1;
    }

    .feature-card:hover .feature-icon-shell {
        background: rgba(184, 50, 40, 0.2);
        box-shadow: 0 0 30px rgba(184, 50, 40, 0.4);
    }

    /* Titre feature */
    .feature-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 600 !important;
        font-size: 1.35rem !important;
        letter-spacing: -0.02em !important;
        color: var(--chalk) !important;
        margin-bottom: 0.8rem;
        position: relative;
        z-index: 1;
    }

    /* Texte feature */
    .feature-text {
        font-family: 'DM Sans', sans-serif;
        font-weight: 300;
        font-size: 0.9rem;
        line-height: 1.8;
        color: rgba(240, 237, 232, 0.4);
        margin: 0;
        position: relative;
        z-index: 1;
    }

    /* =========================================================
       CTA FINAL
    ========================================================= */
    .features-cta-section {
        position: relative;
        padding: 5rem 0 7rem;
        overflow: hidden;
        text-align: center;
    }

    /* Halo de fond */
    .features-cta-section::before {
        content: "";
        position: absolute;
        inset: -20% -10%;
        background: radial-gradient(ellipse 60% 50% at 50% 100%, rgba(184, 50, 40, 0.08), transparent);
        pointer-events: none;
        z-index: 0;
    }

    .features-cta-section .container { position: relative; z-index: 1; }

    /* Carte CTA */
    .features-cta-card {
        position: relative;
        border-radius: 3px;
        border: 1px solid rgba(240, 237, 232, 0.13);
        background: rgba(10, 10, 15, 0.82);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        box-shadow:
            0 40px 100px rgba(0, 0, 0, 0.55),
            inset 0 1px 0 rgba(240, 237, 232, 0.04);
        padding: 3.5rem 2.5rem;
        overflow: hidden;
    }

    /* Filet rouille */
    .features-cta-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--rust) 35%, var(--rust) 65%, transparent);
        opacity: 0.45;
    }

    /* Coins décoratifs */
    .features-cta-card::after {
        content: "";
        position: absolute;
        top: 0; right: 0;
        width: 100px; height: 100px;
        background: linear-gradient(225deg, rgba(184, 50, 40, 0.1) 0%, transparent 55%);
        pointer-events: none;
    }

    .features-cta-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.28rem 0.9rem;
        border-radius: 2px;
        border: 1px solid rgba(240, 237, 232, 0.13);
        background: rgba(10, 10, 15, 0.5);
        color: rgba(240, 237, 232, 0.35);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.68rem;
        font-weight: 400;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        margin-bottom: 1.6rem;
    }

    .features-cta-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 300 !important;
        font-size: clamp(1.9rem, 3vw + 1rem, 2.8rem) !important;
        letter-spacing: -0.03em !important;
        line-height: 1.1 !important;
        color: var(--chalk) !important;
        margin-bottom: 1rem;
    }

    .features-cta-sub {
        font-family: 'DM Sans', sans-serif;
        font-weight: 300;
        font-size: 0.95rem;
        line-height: 1.8;
        color: rgba(240, 237, 232, 0.38);
        max-width: 26rem;
        margin: 0 auto 2rem;
    }

    /* Bouton CTA */
    .features-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.78rem;
        font-weight: 500;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        padding: 0.85rem 2.2rem;
        border-radius: 2px;
        border: 1px solid var(--rust);
        background: var(--rust);
        color: var(--chalk);
        text-decoration: none;
        box-shadow: 0 12px 40px rgba(184, 50, 40, 0.25);
        transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .features-cta-btn:hover {
        background: #9c2920;
        border-color: #9c2920;
        color: var(--chalk);
        transform: translateY(-2px);
        box-shadow: 0 18px 50px rgba(184, 50, 40, 0.45);
        text-decoration: none;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */
    @media (max-width: 767.98px) {
        .features-hero       { padding: 5rem 0 3.5rem; }
        .features-grid-section { padding: 4rem 0; }
        .feature-card        { padding: 1.6rem 1.4rem; }
        .features-cta-card   { padding: 2.5rem 1.5rem; }
    }
</style>

{{-- ══════════════════════════════════════════
     HERO — FONCTIONNALITÉS
══════════════════════════════════════════ --}}
<section class="features-hero">
    <div class="container text-center">

        <div class="mb-4">
            <span class="features-eyebrow">
                <span class="features-eyebrow-dot"></span>
                Ce que Talentia vous apporte
            </span>
        </div>

        <h1 class="features-hero-title">
            Fonctionnalités pensées<br>pour <em>2026</em>
        </h1>

        <span class="features-title-rule"></span>

        <p class="features-hero-sub">
            Un outil construit comme un produit SaaS moderne&nbsp;: lisible, rapide et sans friction, du premier clic jusqu'à l'export de vos documents.
        </p>

    </div>
</section>

{{-- ══════════════════════════════════════════
     GRILLE FONCTIONNALITÉS
══════════════════════════════════════════ --}}
<section class="features-grid-section">
    <div class="container" style="position:relative;z-index:1;">
        <div class="row g-4 g-lg-5">

            {{-- Feature 1 --}}
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-card-num">01</span>
                    <div class="feature-icon-shell">
                        <i class="bi bi-file-earmark-person"></i>
                    </div>
                    <h4 class="feature-title">CV Professionnels</h4>
                    <p class="feature-text">
                        Accédez à une bibliothèque de CV testés par des recruteurs. Éditez couleurs et polices, modifiez le contenu directement en ligne sans jamais casser la mise en page.
                    </p>
                </div>
            </div>

            {{-- Feature 2 --}}
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-card-num">02</span>
                    <div class="feature-icon-shell">
                        <i class="bi bi-envelope-paper"></i>
                    </div>
                    <h4 class="feature-title">Lettres de Motivation</h4>
                    <p class="feature-text">
                        Des modèles percutants et structurés pour vous démarquer. La mise en page reste toujours parfaite lors de l'exportation et s'adapte à chaque type de poste.
                    </p>
                </div>
            </div>

            {{-- Feature 3 --}}
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-card-num">03</span>
                    <div class="feature-icon-shell">
                        <i class="bi bi-image"></i>
                    </div>
                    <h4 class="feature-title">Bannières LinkedIn</h4>
                    <p class="feature-text">
                        Ajustez vos bannières professionnelles en temps réel pour qu'elles s'accordent à votre identité visuelle et renforcent la cohérence de votre profil LinkedIn.
                    </p>
                </div>
            </div>

            {{-- Feature 4 --}}
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-card-num">04</span>
                    <div class="feature-icon-shell">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h4 class="feature-title">Rapidité Absolue</h4>
                    <p class="feature-text">
                        L'interface est optimisée pour des temps de chargement quasi-instantanés, avec une navigation fluide, même sur des machines modestes ou des connexions lentes.
                    </p>
                </div>
            </div>

            {{-- Feature 5 --}}
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-card-num">05</span>
                    <div class="feature-icon-shell">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4 class="feature-title">Supervision Complète</h4>
                    <p class="feature-text">
                        L'administrateur dispose d'un panneau de contrôle pour ajouter de nouveaux modèles PHP dynamiquement et gérer les utilisateurs inscrits en toute simplicité.
                    </p>
                </div>
            </div>

            {{-- Feature 6 --}}
            <div class="col-md-4">
                <div class="feature-card">
                    <span class="feature-card-num">06</span>
                    <div class="feature-icon-shell">
                        <i class="bi bi-printer"></i>
                    </div>
                    <h4 class="feature-title">Export PDF Natif</h4>
                    <p class="feature-text">
                        Pas de bibliothèques lourdes&nbsp;: le rendu PDF s'appuie sur le moteur d'impression natif du navigateur pour une fidélité parfaite, pixel près, à vos modèles.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     CTA FINAL
══════════════════════════════════════════ --}}
<section class="features-cta-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="features-cta-card">

                    <span class="features-cta-eyebrow">
                        Prochaine étape
                    </span>

                    <h3 class="features-cta-title">
                        Prêt à améliorer<br>votre image&nbsp;?
                    </h3>

                    <p class="features-cta-sub">
                        Rejoignez Talentia et commencez à créer des documents qui reflètent vraiment votre niveau et vos ambitions professionnelles.
                    </p>

                    <a href="{{ route('register') }}" class="features-cta-btn">
                        Créer un compte maintenant
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection