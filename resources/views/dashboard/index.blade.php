@extends('layouts.app')

@section('content')
<style>
    /* ================================================
       DASHBOARD PREMIUM - Design System Coherent
       Palette: --ink #07070c, --chalk #f0ede8, --rust #9c2920
       Typography: Cormorant Garamond + DM Sans
    ================================================ */
    
    :root {
        --ink: #07070c;
        --ink-light: #0f0f14;
        --ink-elevated: #16161d;
        --chalk: #f0ede8;
        --chalk-muted: #a8a5a0;
        --rust: #9c2920;
        --rust-glow: rgba(156, 41, 32, 0.4);
    }

    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap');

    .dashboard-shell {
        position: relative;
        background-color: var(--ink);
        min-height: 100vh;
        padding: 3rem 0 6rem;
        font-family: 'DM Sans', system-ui, sans-serif;
        overflow-x: hidden;
    }

    /* Architectural Grid Background */
    .dashboard-shell::before {
        content: '';
        position: fixed;
        inset: 0;
        background-image: 
            linear-gradient(rgba(240, 237, 232, 0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(240, 237, 232, 0.02) 1px, transparent 1px);
        background-size: 80px 80px;
        mask-image: radial-gradient(ellipse 80% 60% at 50% 30%, black, transparent);
        pointer-events: none;
        z-index: 0;
    }

    /* Ambient Glow */
    .dashboard-shell::after {
        content: '';
        position: fixed;
        top: -20%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, var(--rust-glow), transparent 70%);
        opacity: 0.15;
        pointer-events: none;
        z-index: 0;
    }

    .dashboard-container {
        position: relative;
        z-index: 10;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    /* Decorative Vertical Line */
    .dashboard-accent-line {
        position: fixed;
        left: 60px;
        top: 0;
        bottom: 0;
        width: 1px;
        background: linear-gradient(to bottom, transparent, var(--rust) 30%, var(--rust) 70%, transparent);
        opacity: 0.3;
        z-index: 1;
    }

    .dashboard-accent-line::after {
        content: '';
        position: absolute;
        top: 25%;
        left: -3px;
        width: 7px;
        height: 7px;
        background: var(--rust);
        border-radius: 50%;
        box-shadow: 0 0 20px var(--rust-glow);
    }

    /* ============ HEADER ============ */
    .dashboard-header {
        position: relative;
        margin-bottom: 4rem;
        padding: 3rem;
        background: var(--ink-light);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 24px;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--rust), transparent);
    }

    /* Watermark */
    .dashboard-header::after {
        content: 'T';
        position: absolute;
        right: -40px;
        top: -60px;
        font-family: 'Cormorant Garamond', serif;
        font-size: 320px;
        font-weight: 700;
        color: var(--rust);
        opacity: 0.03;
        pointer-events: none;
        line-height: 1;
    }

    .header-content {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    @media (min-width: 992px) {
        .header-content {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .dashboard-welcome {
        font-family: 'Cormorant Garamond', serif;
        color: var(--chalk);
        font-weight: 500;
        font-size: clamp(2rem, 4vw, 2.75rem);
        letter-spacing: -0.02em;
        margin: 0 0 0.5rem;
        line-height: 1.2;
    }

    .dashboard-welcome-accent {
        color: var(--rust);
        font-style: italic;
    }

    .dashboard-subtitle {
        color: var(--chalk-muted);
        font-size: 1.0625rem;
        font-weight: 400;
        margin: 0;
        max-width: 500px;
    }

    /* Search Bar */
    .dashboard-search-wrapper {
        position: relative;
        width: 100%;
        max-width: 420px;
    }

    .dashboard-search {
        width: 100%;
        background: var(--ink);
        border: 1px solid rgba(240, 237, 232, 0.1);
        border-radius: 12px;
        padding: 1rem 1.25rem 1rem 3.25rem;
        color: var(--chalk);
        font-size: 0.9375rem;
        font-family: 'DM Sans', sans-serif;
        transition: all 0.3s ease;
    }

    .dashboard-search:focus {
        outline: none;
        border-color: var(--rust);
        box-shadow: 0 0 0 3px var(--rust-glow), 0 8px 24px rgba(0, 0, 0, 0.3);
    }

    .dashboard-search::placeholder {
        color: var(--chalk-muted);
        opacity: 0.6;
    }

    .dashboard-search-icon {
        position: absolute;
        left: 1.125rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--chalk-muted);
        font-size: 1.125rem;
        pointer-events: none;
        transition: color 0.3s ease;
    }

    .dashboard-search:focus ~ .dashboard-search-icon {
        color: var(--rust);
    }

    /* ============ CATEGORY SECTIONS ============ */
    .category-section {
        margin-bottom: 5rem;
        position: relative;
    }

    .category-header {
        display: flex;
        align-items: center;
        margin-bottom: 2.5rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid rgba(240, 237, 232, 0.08);
        position: relative;
    }

    .category-header::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 120px;
        height: 2px;
        background: var(--rust);
    }

    .category-title {
        font-family: 'Cormorant Garamond', serif;
        color: var(--chalk);
        font-size: 1.75rem;
        font-weight: 500;
        margin: 0;
        letter-spacing: -0.01em;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .category-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: var(--ink);
        border: 1px solid rgba(240, 237, 232, 0.1);
        color: var(--rust);
        font-size: 1.375rem;
        transition: all 0.3s ease;
    }

    .category-section:hover .category-icon {
        background: var(--rust);
        color: var(--chalk);
        border-color: var(--rust);
        box-shadow: 0 8px 24px var(--rust-glow);
    }

    .category-count {
        background: rgba(156, 41, 32, 0.15);
        color: var(--rust);
        font-size: 0.8125rem;
        padding: 0.375rem 0.875rem;
        border-radius: 999px;
        margin-left: 1rem;
        font-weight: 600;
        font-family: 'DM Sans', sans-serif;
        border: 1px solid rgba(156, 41, 32, 0.2);
    }

    /* ============ TEMPLATE CARDS ============ */
    .templates-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
    }

    .template-card {
        position: relative;
        background: var(--ink-light);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        text-decoration: none;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    /* Accent Line on Hover */
    .template-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 3px;
        height: 0;
        background: var(--rust);
        transition: height 0.4s ease;
        z-index: 10;
        border-radius: 0 0 3px 0;
    }

    .template-card:hover::before {
        height: 100%;
    }

    .template-card:hover {
        transform: translateY(-8px) translateX(4px);
        border-color: rgba(156, 41, 32, 0.3);
        box-shadow: 
            0 20px 50px rgba(0, 0, 0, 0.4),
            0 0 40px var(--rust-glow);
    }

    .template-thumb {
        position: relative;
        aspect-ratio: 16/11;
        overflow: hidden;
        background: var(--ink);
        border-bottom: 1px solid rgba(240, 237, 232, 0.05);
    }

    .template-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        filter: grayscale(20%);
    }

    .template-card:hover .template-thumb img {
        transform: scale(1.08);
        filter: grayscale(0%);
    }

    .template-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(7, 7, 12, 0.95) 0%, rgba(7, 7, 12, 0.4) 50%, transparent 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .template-card:hover .template-overlay {
        opacity: 1;
    }

    .use-template-btn {
        background: var(--rust);
        color: var(--chalk);
        border: none;
        padding: 0.875rem 1.75rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9375rem;
        font-family: 'DM Sans', sans-serif;
        transform: translateY(20px);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 10px 30px var(--rust-glow);
        display: flex;
        align-items: center;
        gap: 0.625rem;
        cursor: pointer;
    }

    .template-card:hover .use-template-btn {
        transform: translateY(0);
        opacity: 1;
    }

    .use-template-btn:hover {
        background: var(--chalk);
        color: var(--ink);
        transform: scale(1.05);
    }

    .template-info {
        padding: 1.5rem 1.75rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .template-title {
        font-family: 'Cormorant Garamond', serif;
        color: var(--chalk);
        font-size: 1.375rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
        line-height: 1.3;
        transition: color 0.3s ease;
    }

    .template-card:hover .template-title {
        color: var(--rust);
    }

    .template-desc {
        color: var(--chalk-muted);
        font-size: 0.9rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .template-desc i {
        color: var(--rust);
        opacity: 0.8;
    }

    .template-meta {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1rem;
        border-top: 1px solid rgba(240, 237, 232, 0.06);
    }

    .template-badge {
        font-size: 0.6875rem;
        font-weight: 600;
        padding: 0.375rem 0.875rem;
        border-radius: 6px;
        background: rgba(156, 41, 32, 0.12);
        color: var(--rust);
        border: 1px solid rgba(156, 41, 32, 0.2);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-family: 'DM Sans', sans-serif;
    }

    .template-arrow {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: transparent;
        border: 1px solid rgba(240, 237, 232, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--chalk-muted);
        transition: all 0.3s ease;
    }

    .template-card:hover .template-arrow {
        background: var(--rust);
        border-color: var(--rust);
        color: var(--chalk);
        transform: translateX(4px);
    }

    /* ============ ABSTRACT THUMBNAILS ============ */
    .abstract-thumb {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .abstract-cv {
        background: linear-gradient(135deg, var(--ink-elevated) 0%, var(--ink) 100%);
    }
    
    .abstract-cv::before {
        content: '';
        position: absolute;
        width: 50%;
        height: 70%;
        background: rgba(240, 237, 232, 0.02);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 8px;
        box-shadow: 20px 20px 0 rgba(156, 41, 32, 0.1);
    }
    
    .abstract-cv::after {
        content: '';
        position: absolute;
        width: 30%;
        height: 6px;
        top: 28%;
        left: 28%;
        background: var(--rust);
        opacity: 0.4;
        border-radius: 3px;
    }

    .abstract-lettre {
        background: linear-gradient(135deg, var(--ink) 0%, var(--ink-elevated) 100%);
    }
    
    .abstract-lettre::before {
        content: '';
        position: absolute;
        width: 55%;
        height: 75%;
        background: rgba(240, 237, 232, 0.02);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 6px;
    }
    
    .abstract-lettre::after {
        content: '';
        position: absolute;
        width: 35%;
        height: 2px;
        top: 35%;
        left: 25%;
        background: rgba(240, 237, 232, 0.1);
        box-shadow: 
            0 12px 0 rgba(240, 237, 232, 0.08),
            0 24px 0 rgba(240, 237, 232, 0.06),
            0 36px 0 rgba(240, 237, 232, 0.04);
    }

    .abstract-banner {
        background: linear-gradient(45deg, var(--ink-elevated) 0%, var(--ink) 50%, rgba(156, 41, 32, 0.1) 100%);
    }
    
    .abstract-banner::before {
        content: '';
        position: absolute;
        width: 80%;
        height: 40%;
        background: rgba(240, 237, 232, 0.02);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 8px;
    }

    .abstract-default {
        background: radial-gradient(circle at 30% 30%, var(--ink-elevated), var(--ink));
    }

    .abstract-icon {
        font-size: 2.5rem;
        color: rgba(240, 237, 232, 0.04);
        z-index: 2;
    }

    /* ============ EMPTY STATE ============ */
    .empty-state {
        grid-column: 1 / -1;
        background: var(--ink-light);
        border: 1px dashed rgba(240, 237, 232, 0.12);
        border-radius: 24px;
        padding: 5rem 2rem;
        text-align: center;
    }

    .empty-state-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 2rem;
        background: var(--ink);
        color: var(--rust);
        border-radius: 50%;
        border: 1px solid rgba(156, 41, 32, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        box-shadow: 0 0 40px var(--rust-glow);
    }

    .empty-state h3 {
        font-family: 'Cormorant Garamond', serif;
        color: var(--chalk);
        font-size: 2rem;
        font-weight: 500;
        margin-bottom: 0.75rem;
    }

    .empty-state p {
        color: var(--chalk-muted);
        font-size: 1.0625rem;
        max-width: 450px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 768px) {
        .dashboard-shell {
            padding: 2rem 0 4rem;
        }

        .dashboard-container {
            padding: 0 1.25rem;
        }

        .dashboard-accent-line {
            display: none;
        }

        .dashboard-header {
            padding: 2rem 1.5rem;
        }

        .templates-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .category-title {
            font-size: 1.5rem;
        }

        .category-icon {
            width: 44px;
            height: 44px;
            font-size: 1.125rem;
        }
    }

    /* Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
        .template-card,
        .template-thumb img,
        .use-template-btn,
        .category-icon,
        .template-arrow {
            transition: none;
        }
    }
</style>

<div class="dashboard-shell">
    <!-- Decorative Line -->
    <div class="dashboard-accent-line"></div>

    <div class="dashboard-container">
        
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-content">
                <div>
                    <h1 class="dashboard-welcome">
                        Bienvenue, <span class="dashboard-welcome-accent">{{ Auth::user()->name }}</span>
                    </h1>
                    <p class="dashboard-subtitle">Selectionnez une categorie de modele pour commencer a creer votre document professionnel.</p>
                </div>
                
                <form method="GET" action="{{ route('dashboard') }}" class="dashboard-search-wrapper">
                    <input 
                        type="text" 
                        name="search" 
                        class="dashboard-search" 
                        placeholder="Rechercher des modeles..."
                        value="{{ request('search') }}"
                    >
                    <i class="bi bi-search dashboard-search-icon"></i>
                </form>
            </div>
        </header>

        @php
            $groupedTemplates = [];
            foreach($templates as $template) {
                $category = $template->category ?: 'Autre';
                if(!isset($groupedTemplates[$category])) {
                    $groupedTemplates[$category] = [];
                }
                $groupedTemplates[$category][] = $template;
            }
            
            $categoryInfo = [
                'CV' => ['icon' => 'bi-person-vcard', 'label' => 'Modeles de CV'],
                'Lettre' => ['icon' => 'bi-envelope-paper', 'label' => 'Lettres de Motivation'],
                'Banner' => ['icon' => 'bi-card-image', 'label' => 'Bannieres'],
                'Autre' => ['icon' => 'bi-file-earmark-richtext', 'label' => 'Autres Modeles']
            ];
        @endphp

        @if(count($groupedTemplates) > 0)
            @foreach($groupedTemplates as $category => $categoryTemplates)
                @php
                    $catIcon = $categoryInfo[$category]['icon'] ?? 'bi-file-earmark-richtext';
                    $catLabel = $categoryInfo[$category]['label'] ?? $category;
                @endphp
                <section class="category-section">
                    <div class="category-header">
                        <h2 class="category-title">
                            <span class="category-icon">
                                <i class="bi {{ $catIcon }}"></i>
                            </span>
                            {{ $catLabel }}
                            <span class="category-count">{{ count($categoryTemplates) }}</span>
                        </h2>
                    </div>

                    <div class="templates-grid">
                        @foreach($categoryTemplates as $template)
                            <div class="template-card" onclick='openPreview({{ $template->id }}, @json($template->name), @json($template->category), "{{ $template->thumbnail ? asset('storage/'.$template->thumbnail) : '' }}", "{{ route('template.edit', $template->id) }}", @json($template->description), @json($template->features))'>
                                <div class="template-thumb">
                                    @if($template->thumbnail)
                                        <img src="{{ asset('storage/'.$template->thumbnail) }}" alt="{{ $template->name }}" loading="lazy">
                                    @else
                                        @php
                                            $abstractClass = 'abstract-default';
                                            if(strtolower($template->category) == 'cv') $abstractClass = 'abstract-cv';
                                            elseif(strtolower($template->category) == 'lettre') $abstractClass = 'abstract-lettre';
                                            elseif(strtolower($template->category) == 'banner') $abstractClass = 'abstract-banner';
                                        @endphp
                                        <div class="abstract-thumb {{ $abstractClass }}">
                                            <i class="bi bi-file-earmark-richtext abstract-icon"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="template-overlay">
                                        <span class="use-template-btn">
                                            <i class="bi bi-pencil-square"></i>
                                            Utiliser ce modele
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="template-info">
                                    <div>
                                        <h3 class="template-title">{{ $template->name }}</h3>
                                        <p class="template-desc">
                                            <i class="bi bi-magic"></i>
                                            Personnalisable en quelques clics
                                        </p>
                                    </div>
                                    <div class="template-meta">
                                        <span class="template-badge">{{ $template->category }}</span>
                                        <span class="template-arrow">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-search"></i>
                </div>
                <h3>Aucun modele trouve</h3>
                <p>Nous n'avons trouve aucun modele correspondant a vos criteres de recherche. Essayez de modifier vos mots-cles.</p>
            </div>
        @endif

    </div>
</div>

<!-- Preview Modal & Scripts -->
<style>
    .preview-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none; /* Changed from flex to prevent blocking */
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.15s ease-out;
    }
    .preview-modal.show {
        opacity: 1;
        pointer-events: auto;
    }
    .preview-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(7, 7, 12, 0.9);
        backdrop-filter: blur(10px);
    }
    .preview-modal-content {
        position: relative;
        width: 90%;
        max-width: 1000px;
        background: var(--ink-light);
        border: 1px solid rgba(240, 237, 232, 0.1);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 25px 80px rgba(0,0,0,0.8);
        transform: translateY(20px) scale(0.97);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
    }
    @media(min-width: 768px) {
        .preview-modal-content {
            flex-direction: row;
            height: 600px;
        }
    }
    .preview-modal.show .preview-modal-content {
        transform: translateY(0) scale(1);
    }
    .preview-modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(7, 7, 12, 0.5);
        color: var(--chalk);
        border: 1px solid rgba(240, 237, 232, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        z-index: 10;
        transition: all 0.2s;
    }
    .preview-modal-close:hover {
        background: var(--rust);
        border-color: var(--rust);
        transform: rotate(90deg);
    }
    .preview-image-container {
        flex: 1.2;
        background: var(--ink);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        border-right: 1px solid rgba(240, 237, 232, 0.05);
        min-height: 250px; /* Ensure it doesn't collapse */
    }
    .preview-image-container img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        object-fit: contain;
    }
    .preview-details {
        flex: 1;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--chalk-muted);
        margin-bottom: 12px;
        font-size: 1rem;
    }
    .text-success { color: #22c55e !important; }
    .template-card { cursor: pointer; }
</style>

<div id="previewModal" class="preview-modal">
    <div class="preview-modal-backdrop" onclick="closePreview()"></div>
    <div class="preview-modal-content">
        <button class="preview-modal-close" onclick="closePreview()">
            <i class="bi bi-x-lg"></i>
        </button>
        <div class="preview-image-container">
            <img id="previewImage" src="" alt="Preview">
            <div id="previewPlaceholder" class="abstract-thumb abstract-default" style="display: none; width: 100%; height: 100%; border-radius: 8px;">
                <i class="bi bi-file-earmark-richtext abstract-icon" style="font-size: 5rem;"></i>
            </div>
        </div>
        <div class="preview-details">
            <div>
                <span id="previewCategory" class="template-badge mb-2"></span>
                <h2 id="previewTitle" class="template-title mt-2 mb-3" style="font-size: 2.5rem; line-height: 1.1;"></h2>
                <p id="previewDesc" class="template-desc mb-4" style="font-size: 1.1rem; opacity: 0.8;">
                    Ce modele a ete concu par des experts pour maximiser votre impact professionnel. Personnalisez les couleurs, les polices et le contenu en un clin d'oeil.
                </p>
                
                <div id="previewFeatures" class="preview-features" style="margin-bottom: 2rem;">
                    <!-- Features will be injected here -->
                </div>
            </div>

            <a id="previewEditLink" href="#" class="use-template-btn" style="opacity: 1; transform: none; display: inline-flex; width: 100%; justify-content: center; padding: 1.25rem;">
                <i class="bi bi-pencil-square"></i>
                Personnaliser ce modele
            </a>
        </div>
    </div>
</div>

<script>
    function openPreview(id, name, category, thumbUrl, editUrl, description, features) {
        document.getElementById('previewTitle').textContent = name;
        document.getElementById('previewCategory').textContent = category;
        document.getElementById('previewEditLink').href = editUrl;
        
        // Handle Description
        const defaultDesc = "Ce modele a ete concu par des experts pour maximiser votre impact professionnel. Personnalisez les couleurs, les polices et le contenu en un clin d'oeil.";
        document.getElementById('previewDesc').textContent = description ? description : defaultDesc;

        // Handle Features
        const featuresContainer = document.getElementById('previewFeatures');
        featuresContainer.innerHTML = '';
        
        let displayFeatures = features;
        if (!displayFeatures || displayFeatures.length === 0) {
            displayFeatures = [
                "Edition en temps reel",
                "Export PDF / PNG / JPEG",
                "Palette de couleurs sur mesure"
            ];
        }

        displayFeatures.forEach(feature => {
            if(feature.trim() !== '') {
                const featureDiv = document.createElement('div');
                featureDiv.className = 'feature-item';
                featureDiv.innerHTML = `<i class="bi bi-check2-circle text-success"></i> ${feature}`;
                featuresContainer.appendChild(featureDiv);
            }
        });

        const imgEl = document.getElementById('previewImage');
        const placeholder = document.getElementById('previewPlaceholder');
        
        if (thumbUrl && thumbUrl.trim() !== '') {
            imgEl.src = thumbUrl;
            imgEl.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            imgEl.style.display = 'none';
            placeholder.style.display = 'flex';
        }
        
        const modal = document.getElementById('previewModal');
        modal.style.display = 'flex';
        // Force reflow pour lancer l'animation CSS
        void modal.offsetWidth;
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    function closePreview() {
        const modal = document.getElementById('previewModal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
        
        // Attendre la fin de l'animation CSS (0.15s) avant de masquer l'élément du DOM
        setTimeout(() => {
            if (!modal.classList.contains('show')) {
                modal.style.display = 'none';
            }
        }, 150);
    }
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePreview();
        }
    });
</script>

@endsection
