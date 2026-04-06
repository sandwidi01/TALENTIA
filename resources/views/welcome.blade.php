@extends('layouts.app')

@section('content')

<style>
    /* =========================================================
       VARIABLES LOCALES (CONSERVÉES)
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
       BASE & RESET
    ========================================================= */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: var(--ink);
        color: var(--chalk);
        font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
    }

    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    /* =========================================================
       TYPOGRAPHY SYSTEM
    ========================================================= */
    .display-xl {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 300;
        font-size: clamp(3.5rem, 8vw, 7rem);
        line-height: 0.95;
        letter-spacing: -0.04em;
        color: var(--chalk);
    }

    .display-lg {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 300;
        font-size: clamp(2.5rem, 5vw, 4rem);
        line-height: 1.05;
        letter-spacing: -0.03em;
        color: var(--chalk);
    }

    .text-muted {
        color: rgba(240, 237, 232, 0.5);
    }

    .text-accent {
        color: var(--rust);
        font-style: italic;
    }

    /* =========================================================
       HERO SECTION - EDITORIAL STYLE
    ========================================================= */
    .hero {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 8rem 0 6rem;
        overflow: hidden;
    }

    /* Sophisticated gradient overlay */
    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: 
            radial-gradient(ellipse 80% 50% at 20% 20%, rgba(184, 50, 40, 0.08), transparent 50%),
            radial-gradient(ellipse 60% 40% at 80% 80%, rgba(30, 50, 100, 0.06), transparent 50%);
        pointer-events: none;
    }

    /* Architectural grid pattern */
    .hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(90deg, rgba(240, 237, 232, 0.02) 1px, transparent 1px),
            linear-gradient(0deg, rgba(240, 237, 232, 0.02) 1px, transparent 1px);
        background-size: 80px 80px;
        mask-image: radial-gradient(ellipse 100% 80% at 50% 0%, black, transparent);
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6rem;
        align-items: center;
    }

    /* Vertical accent line */
    .hero-accent-line {
        position: absolute;
        left: 50%;
        top: 20%;
        bottom: 20%;
        width: 1px;
        background: linear-gradient(180deg, transparent, var(--rust), transparent);
        opacity: 0.3;
    }

    /* Eyebrow label */
    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 1.25rem;
        background: rgba(240, 237, 232, 0.03);
        border: 1px solid rgba(240, 237, 232, 0.08);
        border-radius: 100px;
        font-size: 0.7rem;
        font-weight: 500;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: rgba(240, 237, 232, 0.5);
        margin-bottom: 2rem;
    }

    .eyebrow-dot {
        width: 6px;
        height: 6px;
        background: var(--rust);
        border-radius: 50%;
        animation: pulse 2s ease-in-out infinite;
        box-shadow: 0 0 12px rgba(184, 50, 40, 0.5);
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
    }

    .hero-title {
        margin-bottom: 2rem;
    }

    .hero-title em {
        font-style: italic;
        color: var(--rust);
        position: relative;
    }

    .hero-title em::after {
        content: "";
        position: absolute;
        bottom: 0.1em;
        left: 0;
        right: 0;
        height: 2px;
        background: var(--rust);
        opacity: 0.3;
    }

    /* Decorative rule */
    .title-rule {
        width: 60px;
        height: 1px;
        background: var(--rust);
        margin: 2rem 0;
        position: relative;
    }

    .title-rule::before {
        content: "";
        position: absolute;
        left: 0;
        top: -3px;
        width: 8px;
        height: 8px;
        background: var(--rust);
        border-radius: 50%;
    }

    .hero-description {
        font-size: 1.1rem;
        font-weight: 300;
        line-height: 1.8;
        color: rgba(240, 237, 232, 0.45);
        max-width: 480px;
        margin-bottom: 3rem;
    }

    /* CTA Buttons */
    .btn-group {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 3rem;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 2rem;
        background: var(--rust);
        border: 1px solid var(--rust);
        color: var(--chalk);
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        text-decoration: none;
        border-radius: 4px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 24px rgba(184, 50, 40, 0.25);
    }

    .btn-primary:hover {
        background: #9c2920;
        border-color: #9c2920;
        transform: translateY(-2px);
        box-shadow: 0 8px 32px rgba(184, 50, 40, 0.4);
        color: var(--chalk);
        text-decoration: none;
    }

    .btn-primary svg {
        transition: transform 0.3s ease;
    }

    .btn-primary:hover svg {
        transform: translateX(4px);
    }

    .btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 2rem;
        background: transparent;
        border: 1px solid rgba(240, 237, 232, 0.15);
        color: rgba(240, 237, 232, 0.6);
        font-size: 0.75rem;
        font-weight: 400;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        text-decoration: none;
        border-radius: 4px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-outline:hover {
        border-color: rgba(240, 237, 232, 0.35);
        color: var(--chalk);
        background: rgba(240, 237, 232, 0.04);
        text-decoration: none;
    }

    /* Stats pill */
    .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.6rem 1.25rem;
        background: rgba(10, 10, 15, 0.8);
        border: 1px solid rgba(240, 237, 232, 0.08);
        border-radius: 100px;
        font-size: 0.8rem;
        font-weight: 300;
        color: rgba(240, 237, 232, 0.5);
    }

    .stat-dot {
        width: 8px;
        height: 8px;
        background: #22c55e;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(34, 197, 94, 0.5);
    }

    /* =========================================================
       HERO VISUAL - 3D FLOATING CARD
    ========================================================= */
    .hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        perspective: 1200px;
    }

    .visual-wrapper {
        position: relative;
        width: 100%;
        max-width: 480px;
        transform: rotateY(-12deg) rotateX(8deg);
        transform-style: preserve-3d;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .visual-wrapper:hover {
        transform: rotateY(-6deg) rotateX(4deg) translateY(-8px);
    }

    /* Main card */
    .visual-card {
        position: relative;
        background: linear-gradient(145deg, rgba(15, 15, 20, 0.95), rgba(10, 10, 14, 0.98));
        border: 1px solid rgba(240, 237, 232, 0.08);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 
            0 60px 120px -40px rgba(0, 0, 0, 0.8),
            0 30px 60px -30px rgba(0, 0, 0, 0.5),
            inset 0 1px 0 rgba(255, 255, 255, 0.03);
        overflow: hidden;
    }

    /* Glow effect */
    .visual-card::before {
        content: "";
        position: absolute;
        top: -1px;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--rust), transparent);
        opacity: 0.5;
    }

    /* Window controls */
    .window-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid rgba(240, 237, 232, 0.06);
    }

    .window-dots {
        display: flex;
        gap: 6px;
    }

    .window-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(240, 237, 232, 0.1);
    }

    .window-dot:nth-child(1) { background: #ff5f57; }
    .window-dot:nth-child(2) { background: #ffbd2e; }
    .window-dot:nth-child(3) { background: #28c940; }

    .window-title {
        font-size: 0.7rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: rgba(240, 237, 232, 0.3);
    }

    /* Content lines */
    .content-skeleton {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .skeleton-line {
        height: 8px;
        background: rgba(240, 237, 232, 0.06);
        border-radius: 4px;
    }

    .skeleton-line.short { width: 60%; }
    .skeleton-line.medium { width: 80%; }
    .skeleton-line.long { width: 100%; }

    .skeleton-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .skeleton-avatar {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--rust-dim), rgba(184, 50, 40, 0.05));
        border: 1px solid var(--rust);
        border-radius: 8px;
    }

    .skeleton-meta {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    /* Action buttons */
    .skeleton-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .skeleton-btn {
        height: 36px;
        border-radius: 6px;
    }

    .skeleton-btn.primary {
        width: 100px;
        background: var(--rust);
        opacity: 0.8;
    }

    .skeleton-btn.secondary {
        width: 120px;
        background: rgba(240, 237, 232, 0.06);
    }

    /* Floating badges */
    .floating-badge {
        position: absolute;
        padding: 0.6rem 1rem;
        background: rgba(10, 10, 15, 0.95);
        border: 1px solid rgba(240, 237, 232, 0.1);
        border-radius: 8px;
        backdrop-filter: blur(20px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        font-size: 0.75rem;
        font-weight: 400;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .badge-export {
        top: 10%;
        right: -15%;
        color: #4ade80;
        border-color: rgba(74, 222, 128, 0.2);
    }

    .badge-export svg {
        color: #4ade80;
    }

    .badge-progress {
        bottom: 5%;
        left: -10%;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
        min-width: 180px;
    }

    .badge-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.7rem;
        color: rgba(240, 237, 232, 0.4);
        letter-spacing: 0.05em;
    }

    .badge-label-dot {
        width: 5px;
        height: 5px;
        background: var(--rust);
        border-radius: 50%;
    }

    .progress-bar {
        width: 100%;
        height: 4px;
        background: rgba(240, 237, 232, 0.08);
        border-radius: 2px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        width: 75%;
        background: linear-gradient(90deg, var(--rust), rgba(184, 50, 40, 0.5));
        border-radius: 2px;
    }

    /* =========================================================
       TEMPLATES SECTION - BENTO GRID
    ========================================================= */
    .templates-section {
        position: relative;
        padding: 10rem 0;
        overflow: hidden;
    }

    /* Section divider */
    .section-divider {
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(240, 237, 232, 0.1), transparent);
        margin-bottom: 8rem;
    }

    /* Large decorative letter */
    .section-watermark {
        position: absolute;
        top: 5rem;
        right: -5%;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 25rem;
        font-weight: 700;
        line-height: 1;
        color: rgba(240, 237, 232, 0.015);
        pointer-events: none;
        user-select: none;
    }

    .section-header {
        text-align: center;
        margin-bottom: 5rem;
        position: relative;
        z-index: 1;
    }

    .section-header .eyebrow {
        margin-bottom: 1.5rem;
    }

    .section-description {
        max-width: 520px;
        margin: 1.5rem auto 0;
        font-size: 1rem;
        font-weight: 300;
        line-height: 1.8;
        color: rgba(240, 237, 232, 0.4);
    }

    /* Template grid */
    .templates-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }

    /* Template card */
    .template-card {
        position: relative;
        background: rgba(12, 12, 16, 0.9);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .template-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--rust), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .template-card:hover {
        transform: translateY(-8px);
        border-color: rgba(240, 237, 232, 0.12);
        box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.6);
    }

    .template-card:hover::before {
        opacity: 0.6;
    }

    /* Thumbnail */
    .template-thumb {
        position: relative;
        height: 280px;
        background: rgba(8, 8, 12, 1);
        overflow: hidden;
    }

    .template-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .template-card:hover .template-thumb img {
        transform: scale(1.05);
    }

    /* Placeholder thumbnails */
    .thumb-placeholder {
        width: 100%;
        height: 100%;
        padding: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .thumb-inner {
        width: 100%;
        height: 100%;
        border: 1px solid rgba(240, 237, 232, 0.08);
        border-radius: 8px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        background: rgba(15, 15, 20, 0.5);
    }

    .thumb-inner.cv {
        gap: 0.75rem;
    }

    .thumb-inner.letter {
        justify-content: space-between;
        border-color: rgba(74, 222, 128, 0.1);
    }

    .thumb-inner.banner {
        align-items: center;
        justify-content: center;
    }

    .ph-line {
        height: 6px;
        background: rgba(240, 237, 232, 0.06);
        border-radius: 3px;
    }

    .ph-line.w-60 { width: 60%; }
    .ph-line.w-40 { width: 40%; }
    .ph-line.w-80 { width: 80%; }
    .ph-line.w-100 { width: 100%; }
    .ph-line.dim { opacity: 0.5; }

    .thumb-columns {
        display: flex;
        gap: 0.75rem;
        flex: 1;
        margin-top: 1rem;
    }

    .thumb-col {
        border-radius: 4px;
        background: rgba(240, 237, 232, 0.04);
    }

    .thumb-col.main { flex: 2; }
    .thumb-col.side { flex: 1; background: rgba(240, 237, 232, 0.025); }

    /* Card body */
    .template-body {
        padding: 1.5rem;
        border-top: 1px solid rgba(240, 237, 232, 0.06);
    }

    .template-category {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        background: rgba(240, 237, 232, 0.03);
        border: 1px solid rgba(240, 237, 232, 0.08);
        border-radius: 4px;
        font-size: 0.65rem;
        font-weight: 500;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: rgba(240, 237, 232, 0.4);
        margin-bottom: 0.75rem;
    }

    .template-name {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--chalk);
        margin-bottom: 1rem;
        letter-spacing: -0.01em;
    }

    .template-btn {
        display: block;
        width: 100%;
        padding: 0.75rem 1.25rem;
        background: transparent;
        border: 1px solid rgba(240, 237, 232, 0.1);
        border-radius: 6px;
        color: rgba(240, 237, 232, 0.5);
        font-size: 0.72rem;
        font-weight: 400;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .template-btn:hover {
        border-color: var(--rust);
        color: var(--chalk);
        background: var(--rust-dim);
        text-decoration: none;
    }

    /* Empty state */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 4rem 2rem;
        color: rgba(240, 237, 232, 0.3);
        font-weight: 300;
    }

    /* =========================================================
       TESTIMONIALS SECTION - MARQUEE
    ========================================================= */
    .testimonials-section {
        position: relative;
        padding: 10rem 0 8rem;
        overflow: hidden;
    }

    /* Ambient gradient */
    .testimonials-section::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(184, 50, 40, 0.05), transparent 60%);
        pointer-events: none;
    }

    /* Marquee container */
    .marquee-wrapper {
        overflow: hidden;
        mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
        margin-top: 4rem;
    }

    .marquee-track {
        display: flex;
        gap: 1.5rem;
        animation: scroll 35s linear infinite;
    }

    .marquee-track.reverse {
        animation-direction: reverse;
    }

    .marquee-track:hover {
        animation-play-state: paused;
    }

    @keyframes scroll {
        from { transform: translateX(0); }
        to { transform: translateX(calc(-50% - 0.75rem)); }
    }

    /* Testimonial card */
    .testimonial-card {
        flex-shrink: 0;
        width: 360px;
        padding: 2rem;
        background: rgba(12, 12, 16, 0.9);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 12px;
        position: relative;
        transition: all 0.3s ease;
    }

    .testimonial-card:hover {
        border-color: rgba(240, 237, 232, 0.12);
        transform: translateY(-4px);
    }

    /* Decorative corner */
    .testimonial-card::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 60px;
        height: 60px;
        background: linear-gradient(225deg, rgba(184, 50, 40, 0.08), transparent 70%);
        border-radius: 0 12px 0 0;
    }

    /* Stars */
    .testimonial-stars {
        display: flex;
        gap: 0.25rem;
        margin-bottom: 1.25rem;
    }

    .star {
        color: var(--rust);
        font-size: 0.85rem;
        opacity: 0.8;
    }

    /* Icon badge */
    .testimonial-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: var(--chalk);
        border: 1px solid var(--rust);
        border-radius: 6px;
        margin-bottom: 1rem;
    }

    .testimonial-icon svg {
        color: var(--rust);
    }

    .testimonial-quote {
        font-size: 0.95rem;
        font-weight: 300;
        line-height: 1.8;
        color: rgba(240, 237, 232, 0.5);
        font-style: italic;
        margin-bottom: 1.5rem;
    }

    .testimonial-divider {
        width: 32px;
        height: 1px;
        background: var(--rust);
        opacity: 0.4;
        margin-bottom: 1rem;
    }

    .testimonial-author {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.05rem;
        font-weight: 600;
        color: rgba(240, 237, 232, 0.75);
        letter-spacing: -0.01em;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */
    @media (max-width: 1024px) {
        .hero-content {
            grid-template-columns: 1fr;
            gap: 4rem;
            text-align: center;
        }

        .hero-accent-line {
            display: none;
        }

        .title-rule {
            margin: 2rem auto;
        }

        .hero-description {
            margin: 0 auto 3rem;
        }

        .btn-group {
            justify-content: center;
        }

        .stat-pill {
            display: inline-flex;
        }

        .hero-visual {
            order: -1;
        }

        .visual-wrapper {
            transform: rotateY(-6deg) rotateX(4deg);
            max-width: 400px;
        }

        .badge-export {
            right: 0;
        }

        .badge-progress {
            left: 0;
        }

        .templates-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .hero {
            padding: 6rem 0 4rem;
            min-height: auto;
        }

        .templates-section,
        .testimonials-section {
            padding: 6rem 0;
        }

        .templates-grid {
            grid-template-columns: 1fr;
        }

        .template-thumb {
            height: 220px;
        }

        .visual-wrapper {
            transform: none;
        }

        .visual-wrapper:hover {
            transform: translateY(-4px);
        }

        .floating-badge {
            display: none;
        }

        .section-watermark {
            font-size: 15rem;
        }

        .testimonial-card {
            width: 300px;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0 1.25rem;
        }

        .btn-group {
            flex-direction: column;
        }

        .btn-primary,
        .btn-outline {
            width: 100%;
            justify-content: center;
        }
    }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce) {
        .marquee-track,
        .eyebrow-dot {
            animation: none;
        }

        .visual-wrapper,
        .template-card,
        .testimonial-card {
            transition: none;
        }
    }
</style>

{{-- ══════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════ --}}
<section class="hero">
    <div class="hero-accent-line"></div>
    <div class="container">
        <div class="hero-content">

            {{-- Text Column --}}
            <div class="hero-text">
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    Façonnez l'image que le monde retiendra de vous.
                </div>

                <h1 class="hero-title display-xl">
                    Créez des<br>
                    documents<br>
                    <em>professionnels</em>
                </h1>

                <div class="title-rule"></div>

                <p class="hero-description">
                    Talentia centralise CV, lettres de motivation et bannières LinkedIn dans une interface pensée pour les talents de 2026&nbsp;: rapide, précise et visuellement mémorable.
                </p>

                <div class="btn-group">
                    <a href="{{ route('register') }}" class="btn-primary">
                        Créer un compte gratuit
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="#templates" class="btn-outline">
                        Voir les modèles
                    </a>
                </div>

                <div class="stat-pill">
                    <span class="stat-dot"></span>
                    Générez un premier CV structuré en moins de 3 minutes
                </div>
            </div>

            {{-- Visual Column --}}
            <div class="hero-visual">
                <div class="visual-wrapper">
                    <div class="visual-card">
                        <div class="window-bar">
                            <div class="window-dots">
                                <span class="window-dot"></span>
                                <span class="window-dot"></span>
                                <span class="window-dot"></span>
                            </div>
                            <span class="window-title">CV Builder</span>
                        </div>

                        <div class="skeleton-header">
                            <div class="skeleton-avatar"></div>
                            <div class="skeleton-meta">
                                <div class="skeleton-line medium"></div>
                                <div class="skeleton-line short" style="opacity: 0.5;"></div>
                            </div>
                        </div>

                        <div class="content-skeleton">
                            <div class="skeleton-line long"></div>
                            <div class="skeleton-line medium"></div>
                            <div class="skeleton-line short"></div>
                        </div>

                        <div class="skeleton-actions">
                            <div class="skeleton-btn primary"></div>
                            <div class="skeleton-btn secondary"></div>
                        </div>
                    </div>

                    {{-- Floating badges --}}
                    <div class="floating-badge badge-export">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        Export PDF instantané
                    </div>

                    <div class="floating-badge badge-progress">
                        <div class="badge-label">
                            <span class="badge-label-dot"></span>
                           Conçu par des experts, personnalisé par vous.
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     TEMPLATES SECTION
══════════════════════════════════════════ --}}
<section id="templates" class="templates-section">
    <div class="section-watermark">M</div>
    <div class="section-divider"></div>
    
    <div class="container">
        <div class="section-header">
            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                Bibliothèque de modèles
            </div>
            <h2 class="display-lg">
                Modèles <em class="text-accent">prêts à l'emploi</em>
            </h2>
            <p class="section-description">
                Des designs pensés pour les recruteurs, optimisés pour la lisibilité et la clarté, sans sacrifier l'impact visuel.
            </p>
        </div>

        <div class="templates-grid">
            @forelse($templates as $template)
                <div class="template-card" onclick="window.location='{{ route('login') }}'">
                    
                    {{-- Thumbnail --}}
                    <div class="template-thumb">
                        @if($template->thumbnail)
                            <img src="{{ asset('storage/'.$template->thumbnail) }}" alt="{{ $template->name }}">
                        @elseif($template->category === 'CV')
                            <div class="thumb-placeholder">
                                <div class="thumb-inner cv">
                                    <div class="ph-line w-60"></div>
                                    <div class="ph-line w-40 dim"></div>
                                    <div class="thumb-columns">
                                        <div class="thumb-col main"></div>
                                        <div class="thumb-col side"></div>
                                    </div>
                                </div>
                            </div>
                        @elseif($template->category === 'Lettre')
                            <div class="thumb-placeholder">
                                <div class="thumb-inner letter">
                                    <div style="display: flex; justify-content: space-between;">
                                        <div class="ph-line w-40" style="margin: 0;"></div>
                                        <div class="ph-line w-40 dim" style="margin: 0;"></div>
                                    </div>
                                    <div>
                                        <div class="ph-line w-100"></div>
                                        <div class="ph-line w-100"></div>
                                        <div class="ph-line w-80 dim"></div>
                                    </div>
                                    <div class="ph-line w-40" style="margin: 0;"></div>
                                </div>
                            </div>
                        @else
                            <div class="thumb-placeholder">
                                <div class="thumb-inner banner">
                                    <div style="padding: 0.75rem 1.5rem; border: 1px solid rgba(240, 237, 232, 0.08); border-radius: 6px;">
                                        <div class="ph-line" style="width: 120px; margin: 0;"></div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Body --}}
                    <div class="template-body">
                        <span class="template-category">{{ $template->category }}</span>
                        <h3 class="template-name">{{ $template->name }}</h3>
                        <a href="{{ route('login') }}" class="template-btn">
                            Utiliser ce modèle
                        </a>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p>Aucun modèle disponible pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     TESTIMONIALS SECTION
══════════════════════════════════════════ --}}
<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                Témoignages
            </div>
            <h2 class="display-lg">
                Une expérience <em class="text-accent">fluide</em>
            </h2>
            <p class="section-description">
                Micro-interactions, vitesse et clarté&nbsp;: tout est pensé pour que la création de vos documents devienne un moment agréable.
            </p>
        </div>
    </div>

    {{-- Row 1 - Left to Right --}}
    <div class="marquee-wrapper">
        @php
            $row1 = [
                ['stars' => true, 'text' => '"Une interface d\'une propreté incroyable. Créer mon CV m\'a pris 5 minutes chrono."', 'name' => 'Alice, Designer UX'],
                ['stars' => true, 'text' => '"L\'export PDF est instantané et le rendu est parfait. Exactement ce dont j\'avais besoin."', 'name' => 'Marc, Ingénieur'],
                ['stars' => true, 'text' => '"Pas de fioritures, juste l\'essentiel. C\'est rapide, fluide, et très professionnel."', 'name' => 'Sophie, Marketing'],
                ['stars' => true, 'text' => '"Une interface d\'une propreté incroyable. Créer mon CV m\'a pris 5 minutes chrono."', 'name' => 'Alice, Designer UX'],
                ['stars' => true, 'text' => '"L\'export PDF est instantané et le rendu est parfait. Exactement ce dont j\'avais besoin."', 'name' => 'Marc, Ingénieur'],
                ['stars' => true, 'text' => '"Pas de fioritures, juste l\'essentiel. C\'est rapide, fluide, et très professionnel."', 'name' => 'Sophie, Marketing'],
            ];
        @endphp
        <div class="marquee-track">
            @foreach($row1 as $t)
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                    <p class="testimonial-quote">{{ $t['text'] }}</p>
                    <div class="testimonial-divider"></div>
                    <div class="testimonial-author">{{ $t['name'] }}</div>
                </div>
            @endforeach
            @foreach($row1 as $t)
                <div class="testimonial-card" aria-hidden="true">
                    <div class="testimonial-stars">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                    <p class="testimonial-quote">{{ $t['text'] }}</p>
                    <div class="testimonial-divider"></div>
                    <div class="testimonial-author">{{ $t['name'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Row 2 - Right to Left --}}
    <div class="marquee-wrapper" style="margin-top: 1.5rem;">
        @php
            $row2 = [
                ['icon' => true, 'text' => '"La rapidité de chargement est bluffante. Un vrai travail de senior derrière cette plateforme."', 'name' => 'Thomas, Développeur Back-end'],
                ['icon' => true, 'text' => '"J\'ai adoré l\'édition de la bannière LinkedIn. Simple et efficace."', 'name' => 'Elodie, Consultante'],
                ['icon' => true, 'text' => '"Enfin un outil qui comprend les vrais besoins des utilisateurs sans les surcharger."', 'name' => 'Julien, Chef de projet'],
                ['icon' => true, 'text' => '"La rapidité de chargement est bluffante. Un vrai travail de senior derrière cette plateforme."', 'name' => 'Thomas, Développeur Back-end'],
                ['icon' => true, 'text' => '"J\'ai adoré l\'édition de la bannière LinkedIn. Simple et efficace."', 'name' => 'Elodie, Consultante'],
                ['icon' => true, 'text' => '"Enfin un outil qui comprend les vrais besoins des utilisateurs sans les surcharger."', 'name' => 'Julien, Chef de projet'],
            ];
        @endphp
        <div class="marquee-track reverse">
            @foreach($row2 as $t)
                <div class="testimonial-card">
                    <div class="testimonial-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                        </svg>
                    </div>
                    <p class="testimonial-quote">{{ $t['text'] }}</p>
                    <div class="testimonial-divider"></div>
                    <div class="testimonial-author">{{ $t['name'] }}</div>
                </div>
            @endforeach
            @foreach($row2 as $t)
                <div class="testimonial-card" aria-hidden="true">
                    <div class="testimonial-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                        </svg>
                    </div>
                    <p class="testimonial-quote">{{ $t['text'] }}</p>
                    <div class="testimonial-divider"></div>
                    <div class="testimonial-author">{{ $t['name'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
