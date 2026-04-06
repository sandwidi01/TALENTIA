@extends('layouts.app')

@section('content')
<!-- Premium Editor - Talentia Design System -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=DM+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

<style>
    /* ══════════════════════════════════════════════════════════════
       DESIGN SYSTEM - TALENTIA PREMIUM EDITOR
       ══════════════════════════════════════════════════════════════ */
    
    /* HIDE FOOTER GLOBALLY ON THIS PAGE */
    footer {
        display: none !important;
    }

    :root {
        /* Core Palette */
        --ink: #07070c;
        --ink-light: #0d0d14;
        --ink-elevated: #12121a;
        --chalk: #f0ede8;
        --chalk-muted: rgba(240, 237, 232, 0.7);
        --chalk-subtle: rgba(240, 237, 232, 0.4);
        --rust: #9c2920;
        --rust-glow: rgba(156, 41, 32, 0.4);
        --rust-soft: rgba(156, 41, 32, 0.15);
        
        /* Borders & Surfaces */
        --border-subtle: rgba(240, 237, 232, 0.08);
        --border-medium: rgba(240, 237, 232, 0.12);
        --border-strong: rgba(240, 237, 232, 0.2);
        --glass: rgba(7, 7, 12, 0.85);
        --glass-elevated: rgba(18, 18, 26, 0.95);
        
        /* Typography */
        --font-display: 'Cormorant Garamond', Georgia, serif;
        --font-body: 'DM Sans', system-ui, sans-serif;
        
        /* Spacing */
        --header-height: 72px;
        --toolbar-height: 56px;
        --toolbar-width: 64px;
        
        /* Transitions */
        --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
        --transition-fast: 0.15s var(--ease-out-expo);
        --transition-medium: 0.3s var(--ease-out-expo);
        --transition-slow: 0.5s var(--ease-out-expo);
    }

    *, *::before, *::after {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        background-color: var(--ink);
        color: var(--chalk);
        font-family: var(--font-body);
        overflow: hidden;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* ══════════════════════════════════════════════════════════════
       EDITOR CONTAINER
       ══════════════════════════════════════════════════════════════ */

    .editor-container {
        display: flex;
        flex-direction: column;
        height: 100vh;
        width: 100vw;
        margin: -1.5rem;
        position: relative;
        background: var(--ink);
    }

    /* Decorative Grid Background */
    .editor-container::before {
        content: '';
        position: fixed;
        inset: 0;
        background-image: 
            linear-gradient(var(--border-subtle) 1px, transparent 1px),
            linear-gradient(90deg, var(--border-subtle) 1px, transparent 1px);
        background-size: 60px 60px;
        mask-image: radial-gradient(ellipse 80% 60% at 50% 30%, black 20%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    /* Ambient Glow */
    .editor-container::after {
        content: '';
        position: fixed;
        top: -200px;
        right: 10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, var(--rust-glow) 0%, transparent 70%);
        filter: blur(120px);
        opacity: 0.3;
        pointer-events: none;
        z-index: 0;
    }

    /* ══════════════════════════════════════════════════════════════
       HEADER
       ══════════════════════════════════════════════════════════════ */

    .editor-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 32px;
        height: var(--header-height);
        background: var(--glass);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--border-subtle);
        flex-shrink: 0;
        z-index: 100;
        position: relative;
    }

    /* Header accent line */
    .editor-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 32px;
        width: 120px;
        height: 1px;
        background: linear-gradient(90deg, var(--rust), transparent);
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .btn-back {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        color: var(--chalk-muted);
        text-decoration: none;
        font-size: 1.25rem;
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        background: transparent;
        transition: all var(--transition-fast);
        position: relative;
        overflow: hidden;
    }

    .btn-back::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--rust);
        opacity: 0;
        transition: opacity var(--transition-fast);
    }

    .btn-back:hover {
        color: var(--chalk);
        border-color: var(--rust);
        transform: translateX(-2px);
    }

    .btn-back:hover::before {
        opacity: 0.1;
    }

    .btn-back i {
        position: relative;
        z-index: 1;
    }

    /* Document Name Input Group */
    .doc-name-group {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .doc-name-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--chalk-subtle);
        font-weight: 500;
    }

    .template-name {
        background: transparent;
        border: none;
        border-bottom: 1px solid transparent;
        color: var(--chalk);
        font-family: var(--font-display);
        font-size: 1.35rem;
        font-weight: 500;
        outline: none;
        width: 280px;
        padding: 4px 0;
        transition: all var(--transition-fast);
    }

    .template-name:hover {
        border-bottom-color: var(--border-medium);
    }

    .template-name:focus {
        border-bottom-color: var(--rust);
    }

    .template-name::placeholder {
        color: var(--chalk-subtle);
    }

    /* Header Center - Status */
    .header-center {
        display: flex;
        align-items: center;
        gap: 16px;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
    }

    .save-status {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        color: var(--chalk-subtle);
    }

    .save-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        animation: pulse-green 2s infinite;
    }

    @keyframes pulse-green {
        0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
        50% { opacity: 0.8; box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
    }

    /* Header Right */
    .header-right {
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
    }

    .btn-preview {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        background: transparent;
        border: 1px solid var(--border-medium);
        border-radius: 10px;
        color: var(--chalk-muted);
        font-family: var(--font-body);
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all var(--transition-fast);
    }

    .btn-preview:hover {
        border-color: var(--chalk-subtle);
        color: var(--chalk);
        background: var(--border-subtle);
    }

    .btn-export {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        background: var(--rust);
        border: none;
        border-radius: 10px;
        color: white;
        font-family: var(--font-body);
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all var(--transition-fast);
        position: relative;
        overflow: hidden;
    }

    .btn-export::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 50%);
        opacity: 0;
        transition: opacity var(--transition-fast);
    }

    .btn-export:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 24px var(--rust-glow);
    }

    .btn-export:hover::before {
        opacity: 1;
    }

    .btn-export:active {
        transform: translateY(0);
    }

    .btn-export i {
        position: relative;
        z-index: 1;
    }

    .btn-export span {
        position: relative;
        z-index: 1;
    }

    /* Export Dropdown */
    .dropdown-menu {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: var(--glass-elevated);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--border-medium);
        border-radius: 14px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        min-width: 200px;
        padding: 8px;
        z-index: 1000;
        opacity: 0;
        transform: translateY(-8px) scale(0.96);
        transition: all var(--transition-medium);
    }

    .dropdown-menu.show {
        display: block;
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    .dropdown-header {
        padding: 8px 12px 12px;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--chalk-subtle);
        border-bottom: 1px solid var(--border-subtle);
        margin-bottom: 8px;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        color: var(--chalk-muted);
        text-decoration: none;
        cursor: pointer;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all var(--transition-fast);
        position: relative;
    }

    .dropdown-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 0;
        background: var(--rust);
        border-radius: 0 2px 2px 0;
        transition: height var(--transition-fast);
    }

    .dropdown-item:hover {
        background: var(--rust-soft);
        color: var(--chalk);
    }

    .dropdown-item:hover::before {
        height: 60%;
    }

    .dropdown-item i {
        font-size: 1.1rem;
        width: 20px;
        text-align: center;
    }

    /* ══════════════════════════════════════════════════════════════
       VERTICAL RIGHT TOOLBAR
       ══════════════════════════════════════════════════════════════ */

    .toolbar-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 16px 8px;
        position: fixed;
        right: 0;
        top: var(--header-height);
        height: calc(100vh - var(--header-height));
        width: var(--toolbar-width);
        z-index: 90;
        pointer-events: none;
    }

    .editor-toolbar {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        padding: 14px 10px;
        background: var(--glass-elevated);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid var(--border-medium);
        border-radius: 16px;
        box-shadow: 
            0 4px 24px rgba(0, 0, 0, 0.3),
            0 0 0 1px rgba(255, 255, 255, 0.03) inset;
        pointer-events: auto;
        position: relative;
        max-height: calc(100vh - var(--header-height) - 32px);
        overflow-y: auto;
        overflow-x: visible;
    }

    /* Custom scrollbar for toolbar */
    .editor-toolbar::-webkit-scrollbar {
        width: 4px;
    }

    .editor-toolbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .editor-toolbar::-webkit-scrollbar-thumb {
        background: var(--border-medium);
        border-radius: 2px;
    }

    /* Toolbar accent */
    .editor-toolbar::before {
        content: '';
        position: absolute;
        right: 0;
        top: 24px;
        bottom: 24px;
        width: 1px;
        background: linear-gradient(180deg, transparent, var(--border-strong), transparent);
    }

    .toolbar-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }

    .toolbar-divider {
        width: 28px;
        height: 1px;
        background: var(--border-medium);
        margin: 8px 0;
    }

    .toolbar-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: transparent;
        border: none;
        color: var(--chalk-muted);
        cursor: pointer;
        border-radius: 8px;
        font-size: 1.05rem;
        transition: all var(--transition-fast);
        position: relative;
    }

    .toolbar-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: var(--rust);
        border-radius: 8px;
        opacity: 0;
        transform: scale(0.8);
        transition: all var(--transition-fast);
    }

    .toolbar-btn:hover {
        color: var(--chalk);
    }

    .toolbar-btn:hover::before {
        opacity: 0.1;
        transform: scale(1);
    }

    .toolbar-btn.active {
        color: white;
    }

    .toolbar-btn.active::before {
        opacity: 1;
        transform: scale(1);
    }

    .toolbar-btn i {
        position: relative;
        z-index: 1;
    }

    /* Font Select */
    .toolbar-select {
        appearance: none;
        background: var(--ink-elevated);
        color: var(--chalk-muted);
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        padding: 6px 4px;
        font-family: var(--font-body);
        font-size: 0.65rem;
        outline: none;
        cursor: pointer;
        transition: all var(--transition-fast);
        width: 38px;
        text-align: center;
    }

    .toolbar-select:hover {
        border-color: var(--border-medium);
        color: var(--chalk);
    }

    .toolbar-select:focus {
        border-color: var(--rust);
    }

    .toolbar-select option {
        background: var(--ink-elevated);
        color: var(--chalk);
        padding: 8px;
    }

    /* Color Inputs */
    .color-picker-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }

    .color-picker-wrapper {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }

    .color-picker-label {
        font-size: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--chalk-subtle);
    }

    .toolbar-color {
        width: 28px;
        height: 28px;
        padding: 0;
        border: 2px solid var(--border-medium);
        border-radius: 6px;
        cursor: pointer;
        overflow: hidden;
        transition: all var(--transition-fast);
    }

    .toolbar-color:hover {
        border-color: var(--chalk-subtle);
        transform: scale(1.05);
    }

    .toolbar-color::-webkit-color-swatch-wrapper {
        padding: 0;
    }

    .toolbar-color::-webkit-color-swatch {
        border: none;
        border-radius: 4px;
    }

    /* Toolbar Download Button */
    .toolbar-download-wrapper {
        position: relative;
        margin-top: 6px;
    }

    .toolbar-download-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: var(--rust);
        border: none;
        color: white;
        cursor: pointer;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all var(--transition-fast);
        position: relative;
        box-shadow: 0 4px 12px var(--rust-glow);
    }

    .toolbar-download-btn i {
        position: relative;
        z-index: 1;
    }

    .toolbar-download-btn:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 20px var(--rust-glow);
    }

    .toolbar-download-btn:active {
        transform: scale(0.98);
    }

    /* Toolbar Dropdown Menu */
    .toolbar-dropdown {
        display: none;
        position: fixed;
        background: var(--ink-elevated);
        border: 1px solid var(--border-strong);
        border-radius: 12px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
        min-width: 180px;
        padding: 8px;
        z-index: 99999;
    }

    .toolbar-dropdown.show {
        display: block;
    }

    .toolbar-dropdown::after {
        content: '';
        position: absolute;
        right: -8px;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 0;
        border-left: 8px solid var(--border-strong);
        border-top: 8px solid transparent;
        border-bottom: 8px solid transparent;
    }

    .toolbar-dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        color: var(--chalk);
        text-decoration: none;
        cursor: pointer;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all var(--transition-fast);
        white-space: nowrap;
        background: transparent;
        border: none;
        width: 100%;
        text-align: left;
    }

    .toolbar-dropdown-item:hover {
        background: var(--rust);
        color: white;
    }

    .toolbar-dropdown-item i {
        font-size: 1.1rem;
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }

    .toolbar-dropdown-item span {
        flex: 1;
    }

    /* ══════════════════════════════════════════════════════════════
       WORKSPACE
       ══════════════════════════════════════════════════════════════ */

    .editor-workspace {
        flex: 1;
        overflow: auto;
        display: block;
        padding: 40px 40px 40px 40px;
        background: var(--ink);
        scroll-behavior: smooth;
        position: relative;
        z-index: 1;
        margin-right: var(--toolbar-width);
        height: calc(100vh - var(--header-height));
    }

    /* Custom Scrollbar */
    .editor-workspace::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }

    .editor-workspace::-webkit-scrollbar-track {
        background: var(--ink-light);
    }

    .editor-workspace::-webkit-scrollbar-thumb {
        background: var(--border-medium);
        border-radius: 5px;
        border: 2px solid var(--ink-light);
    }

    .editor-workspace::-webkit-scrollbar-thumb:hover {
        background: var(--border-strong);
    }

    .canvas-wrapper {
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: center;
        margin: 0 auto;
        position: relative;
        padding-top: 20px;
        padding-bottom: 400px;
        min-height: max-content;
        width: fit-content;
    }

    /* Document Shadow Frame */
    .canvas-frame {
        position: relative;
        padding: 3px;
        background: linear-gradient(135deg, var(--border-medium), transparent 50%, var(--border-subtle));
        border-radius: 4px;
    }

    .canvas-frame::before {
        content: '';
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: var(--rust);
        border-radius: 2px;
        opacity: 0.6;
    }

    .document-canvas {
        background-color: white;
        color: black;
        outline: none;
        width: {{ $template->category === 'Banniere' ? '1584px' : '210mm' }};
        min-height: {{ $template->category === 'Banniere' ? '396px' : '297mm' }};
        position: relative;
        box-shadow: 
            0 25px 80px rgba(0, 0, 0, 0.5),
            0 10px 30px rgba(0, 0, 0, 0.3);
        transition: box-shadow var(--transition-medium);
    }

    .document-canvas:focus {
        box-shadow: 
            0 30px 100px rgba(0, 0, 0, 0.6),
            0 15px 40px rgba(0, 0, 0, 0.4),
            0 0 0 2px var(--rust-soft);
    }

    /* ══════════════════════════════════════════════════════════════
       ZOOM CONTROLS
       ══════════════════════════════════════════════════════════════ */

    .zoom-controls {
        position: fixed;
        bottom: 24px;
        right: 88px;
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 6px;
        background: var(--glass-elevated);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--border-medium);
        border-radius: 12px;
        z-index: 100;
    }

    .zoom-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: transparent;
        border: none;
        color: var(--chalk-muted);
        cursor: pointer;
        border-radius: 8px;
        font-size: 1rem;
        transition: all var(--transition-fast);
    }

    .zoom-btn:hover {
        background: var(--border-subtle);
        color: var(--chalk);
    }

    .zoom-level {
        padding: 0 12px;
        font-size: 0.8rem;
        color: var(--chalk-muted);
        font-weight: 500;
        min-width: 50px;
        text-align: center;
    }

    /* ══════════════════════════════════════════════════════════════
       KEYBOARD SHORTCUTS HINT
       ══════════════════════════════════════════════════════════════ */

    .shortcuts-hint {
        position: fixed;
        bottom: 24px;
        left: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 10px 16px;
        background: var(--glass);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid var(--border-subtle);
        border-radius: 10px;
        z-index: 100;
    }

    .shortcut-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        color: var(--chalk-subtle);
    }

    .shortcut-key {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3px 6px;
        background: var(--ink-elevated);
        border: 1px solid var(--border-subtle);
        border-radius: 4px;
        font-family: var(--font-body);
        font-size: 0.65rem;
        font-weight: 500;
        color: var(--chalk-muted);
    }

    /* ══════════════════════════════════════════════════════════════
       PRINT STYLES
       ══════════════════════════════════════════════════════════════ */

    @media print {
        .editor-header,
        .toolbar-container,
        .zoom-controls,
        .shortcuts-hint,
        .toolbar-dropdown {
            display: none !important;
        }
        .editor-workspace {
            padding: 0;
            background: none;
            overflow: visible;
            margin-right: 0;
        }
        .canvas-frame {
            padding: 0;
            background: none;
        }
        .canvas-frame::before {
            display: none;
        }
        .document-canvas {
            box-shadow: none;
            margin: 0;
        }
    }

    /* ══════════════════════════════════════════════════════════════
       RESPONSIVE
       ══════════════════════════════════════════════════════════════ */

    @media (max-width: 1200px) {
        .header-center {
            display: none;
        }
        .shortcuts-hint {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .editor-header {
            padding: 0 16px;
        }
        .template-name {
            width: 160px;
            font-size: 1.1rem;
        }
        .btn-preview {
            display: none;
        }
        .toolbar-container {
            width: 52px;
        }
        .editor-toolbar {
            padding: 8px 6px;
            border-radius: 12px;
        }
        .editor-workspace {
            padding: 20px 16px 40px 16px;
            margin-right: 52px;
        }
    }

    /* ══════════════════════════════════════════════════════════════
       ANIMATIONS
       ══════════════════════════════════════════════════════════════ */

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .editor-toolbar {
        animation: fadeIn 0.4s var(--ease-out-expo) 0.1s both;
    }

    .document-canvas {
        animation: fadeIn 0.5s var(--ease-out-expo) 0.2s both;
    }

    /* Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<div class="editor-container" id="editorContainer">
    <!-- Header -->
    <header class="editor-header">
        <div class="header-left">
            <a href="{{ route('dashboard') }}" class="btn-back" title="Retour au tableau de bord">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div class="doc-name-group">
                <span class="doc-name-label">Document</span>
                <input type="text" id="docNameInput" class="template-name" value="{{ $template->name }}" placeholder="Sans titre" spellcheck="false">
            </div>
        </div>

        <div class="header-center">
            <div class="save-status">
                <span class="save-indicator"></span>
                <span>Sauvegarde automatique</span>
            </div>
        </div>
        
        <div class="header-right">
            <button class="btn-preview" id="btnSourceToggle" title="Code Source">
                <i class="bi bi-code-slash"></i>
                <span>Code Source</span>
            </button>
            <button class="btn-preview" id="btnPreview" title="Apercu">
                <i class="bi bi-eye"></i>
                <span>Apercu</span>
            </button>
            <button class="btn-export" id="btnExportToggle">
                <i class="bi bi-download"></i>
                <span>Exporter</span>
            </button>
            <div class="dropdown-menu" id="exportMenu">
                <div class="dropdown-header">Format d'export</div>
                <a class="dropdown-item" onclick="exportDoc('pdf')">
                    <i class="bi bi-file-earmark-pdf"></i>
                    <span>Document PDF</span>
                </a>
                <a class="dropdown-item" onclick="exportDoc('jpeg')">
                    <i class="bi bi-filetype-jpg"></i>
                    <span>Image JPEG</span>
                </a>
                <a class="dropdown-item" onclick="exportDoc('png')">
                    <i class="bi bi-filetype-png"></i>
                    <span>Image PNG</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Vertical Right Toolbar -->
    <div class="toolbar-container">
        <div class="editor-toolbar">
            <!-- Font Family -->
            <div class="toolbar-group">
                <select id="fontFamilySelect" class="toolbar-select" title="Police">
                    <option value="'DM Sans', sans-serif" selected>DM</option>
                    <option value="'Arial', sans-serif">Ar</option>
                    <option value="'Georgia', serif">Ge</option>
                    <option value="'Times New Roman', serif">Ti</option>
                    <option value="'Courier New', monospace">Co</option>
                    <option value="'Cormorant Garamond', serif">CG</option>
                </select>
            </div>
            
            <div class="toolbar-divider"></div>
            
            <!-- Text Formatting -->
            <div class="toolbar-group">
                <button class="toolbar-btn format-btn" data-cmd="bold" title="Gras (Ctrl+B)">
                    <i class="bi bi-type-bold"></i>
                </button>
                <button class="toolbar-btn format-btn" data-cmd="italic" title="Italique (Ctrl+I)">
                    <i class="bi bi-type-italic"></i>
                </button>
                <button class="toolbar-btn format-btn" data-cmd="underline" title="Souligne (Ctrl+U)">
                    <i class="bi bi-type-underline"></i>
                </button>
                <button class="toolbar-btn format-btn" data-cmd="strikeThrough" title="Barre">
                    <i class="bi bi-type-strikethrough"></i>
                </button>
            </div>

            <div class="toolbar-divider"></div>

            <!-- Alignment -->
            <div class="toolbar-group">
                <button class="toolbar-btn format-btn" data-cmd="justifyLeft" title="Aligner a gauche">
                    <i class="bi bi-text-left"></i>
                </button>
                <button class="toolbar-btn format-btn" data-cmd="justifyCenter" title="Centrer">
                    <i class="bi bi-text-center"></i>
                </button>
                <button class="toolbar-btn format-btn" data-cmd="justifyRight" title="Aligner a droite">
                    <i class="bi bi-text-right"></i>
                </button>
                <button class="toolbar-btn format-btn" data-cmd="justifyFull" title="Justifier">
                    <i class="bi bi-justify"></i>
                </button>
            </div>

            <div class="toolbar-divider"></div>

            <!-- Lists -->
            <div class="toolbar-group">
                <button class="toolbar-btn format-btn" data-cmd="insertUnorderedList" title="Liste a puces">
                    <i class="bi bi-list-ul"></i>
                </button>
                <button class="toolbar-btn format-btn" data-cmd="insertOrderedList" title="Liste numerotee">
                    <i class="bi bi-list-ol"></i>
                </button>
            </div>
            
            <div class="toolbar-divider"></div>
            
            <!-- Colors -->
            <div class="toolbar-group color-picker-group">
                <div class="color-picker-wrapper">
                    <span class="color-picker-label">Texte</span>
                    <input type="color" id="textColorInput" class="toolbar-color" value="#000000" title="Couleur du texte">
                </div>
                <div class="color-picker-wrapper">
                    <span class="color-picker-label">Theme</span>
                    <input type="color" id="themeColorInput" class="toolbar-color" value="#9c2920" title="Couleur du theme">
                </div>
            </div>
            
            <div class="toolbar-divider"></div>
            
            <!-- Insert -->
            <div class="toolbar-group">
                <button class="toolbar-btn" id="btnInsertImage" title="Inserer une image">
                    <i class="bi bi-image"></i>
                </button>
                <button class="toolbar-btn" id="btnInsertTable" title="Inserer un tableau">
                    <i class="bi bi-table"></i>
                </button>
                <button class="toolbar-btn" id="btnInsertHR" title="Inserer une ligne">
                    <i class="bi bi-hr"></i>
                </button>
            </div>

            <div class="toolbar-divider"></div>

            <!-- Download -->
            <div class="toolbar-group">
                <div class="toolbar-download-wrapper">
                    <button class="toolbar-download-btn" id="btnToolbarDownload" title="Telecharger">
                        <i class="bi bi-download"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar Dropdown Menu (outside toolbar for z-index) -->
    <div class="toolbar-dropdown" id="toolbarDownloadMenu">
        <button class="toolbar-dropdown-item" onclick="exportFromToolbar('pdf')">
            <i class="bi bi-file-earmark-pdf"></i>
            <span>Exporter en PDF</span>
        </button>
        <button class="toolbar-dropdown-item" onclick="exportFromToolbar('png')">
            <i class="bi bi-filetype-png"></i>
            <span>Exporter en PNG</span>
        </button>
        <button class="toolbar-dropdown-item" onclick="exportFromToolbar('jpeg')">
            <i class="bi bi-filetype-jpg"></i>
            <span>Exporter en JPEG</span>
        </button>
    </div>

    <!-- Workspace -->
    <main class="editor-workspace" id="editorWorkspace">
        <div class="canvas-wrapper">
            <div class="canvas-frame" id="canvasFrame">
                <div id="documentCanvas" class="document-canvas" contenteditable="true" spellcheck="true" style="font-family: 'DM Sans', sans-serif;">
                    {!! $templateContent !!}
                </div>
                <textarea id="sourceEditor" class="document-canvas" style="display: none; width: 100%; height: 100%; min-height: 297mm; padding: 20px; font-family: monospace; background: #1e1e1e; color: #d4d4d4; border: none; resize: none;"></textarea>
            </div>
        </div>
    </main>

    <!-- Zoom Controls -->
    <div class="zoom-controls">
        <button class="zoom-btn" id="zoomOut" title="Zoom arriere">
            <i class="bi bi-dash"></i>
        </button>
        <span class="zoom-level" id="zoomLevel">100%</span>
        <button class="zoom-btn" id="zoomIn" title="Zoom avant">
            <i class="bi bi-plus"></i>
        </button>
    </div>

    <!-- Keyboard Shortcuts Hint -->
    <div class="shortcuts-hint">
        <div class="shortcut-item">
            <span class="shortcut-key">Ctrl</span>
            <span>+</span>
            <span class="shortcut-key">B</span>
            <span>Gras</span>
        </div>
        <div class="shortcut-item">
            <span class="shortcut-key">Ctrl</span>
            <span>+</span>
            <span class="shortcut-key">I</span>
            <span>Italique</span>
        </div>
        <div class="shortcut-item">
            <span class="shortcut-key">Ctrl</span>
            <span>+</span>
            <span class="shortcut-key">U</span>
            <span>Souligne</span>
        </div>
    </div>
</div>

<input type="file" id="imageUpload" accept="image/*" style="display:none;">

<script src="https://cdnjs.cloudflare.com/ajax/libs/html-to-image/1.11.11/html-to-image.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    const canvas = document.getElementById('documentCanvas');
    const imageUploadInput = document.getElementById('imageUpload');
    let currentPhotoTarget = null;
    let isDraggingImage = false;
    let imgDragStartX = 0;
    let imgDragStartY = 0;
    let currentZoom = 100;

    // Toggle Source Code
    const sourceToggle = document.getElementById('btnSourceToggle');
    const sourceEditor = document.getElementById('sourceEditor');
    const saveIndicator = document.querySelector('.save-indicator');
    let isSourceMode = false;

    sourceToggle.addEventListener('click', () => {
        isSourceMode = !isSourceMode;
        if (isSourceMode) {
            sourceEditor.value = canvas.innerHTML;
            canvas.style.display = 'none';
            sourceEditor.style.display = 'block';
            sourceToggle.classList.add('active');
            sourceToggle.innerHTML = '<i class="bi bi-display"></i><span>Apercu Visuel</span>';
        } else {
            canvas.innerHTML = sourceEditor.value;
            sourceEditor.style.display = 'none';
            canvas.style.display = 'block';
            sourceToggle.classList.remove('active');
            sourceToggle.innerHTML = '<i class="bi bi-code-slash"></i><span>Code Source</span>';
            initAutoFill();
            triggerSave();
        }
    });

    // Auto-saving functionality
    let saveTimeout;
    function triggerSave() {
        clearTimeout(saveTimeout);
        saveIndicator.style.background = '#eab308'; // yellow for pending
        saveIndicator.style.boxShadow = '0 0 0 0 rgba(234, 179, 8, 0.4)';
        saveTimeout = setTimeout(saveToServer, 1500);
    }
    
    canvas.addEventListener('input', triggerSave);
    sourceEditor.addEventListener('input', triggerSave);
    
    async function saveToServer() {
        const content = isSourceMode ? sourceEditor.value : canvas.innerHTML;
        try {
            const res = await fetch('{{ route('template.save_source', $template->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ content })
            });
            if(res.ok) {
                saveIndicator.style.background = '#22c55e'; // green
                saveIndicator.style.boxShadow = 'none';
            } else {
                saveIndicator.style.background = '#ef4444'; // red
            }
        } catch (e) {
            saveIndicator.style.background = '#ef4444'; // red
        }
    }

    // Export Dropdown
    const btnExportToggle = document.getElementById('btnExportToggle');
    const exportMenu = document.getElementById('exportMenu');
    
    btnExportToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        exportMenu.classList.toggle('show');
    });
    
    document.addEventListener('click', (e) => {
        if (!exportMenu.contains(e.target) && e.target !== btnExportToggle) {
            exportMenu.classList.remove('show');
        }
    });

    // Toolbar Download Dropdown
    const btnToolbarDownload = document.getElementById('btnToolbarDownload');
    const toolbarDownloadMenu = document.getElementById('toolbarDownloadMenu');
    
    function positionToolbarDropdown() {
        const btnRect = btnToolbarDownload.getBoundingClientRect();
        const menuWidth = 180;
        const menuHeight = toolbarDownloadMenu.offsetHeight || 150;
        toolbarDownloadMenu.style.top = (btnRect.top + btnRect.height / 2 - menuHeight / 2) + 'px';
        toolbarDownloadMenu.style.left = (btnRect.left - menuWidth - 12) + 'px';
    }
    
    btnToolbarDownload.addEventListener('click', (e) => {
        e.stopPropagation();
        toolbarDownloadMenu.classList.toggle('show');
        if (toolbarDownloadMenu.classList.contains('show')) {
            positionToolbarDropdown();
        }
        exportMenu.classList.remove('show');
    });
    
    document.addEventListener('click', (e) => {
        if (!toolbarDownloadMenu.contains(e.target) && !btnToolbarDownload.contains(e.target)) {
            toolbarDownloadMenu.classList.remove('show');
        }
    });

    // Export from toolbar function
    window.exportFromToolbar = function(format) {
        toolbarDownloadMenu.classList.remove('show');
        exportDoc(format);
    };

    // Zoom Controls
    const zoomIn = document.getElementById('zoomIn');
    const zoomOut = document.getElementById('zoomOut');
    const zoomLevel = document.getElementById('zoomLevel');

    function updateZoom(delta) {
        currentZoom = Math.min(200, Math.max(50, currentZoom + delta));
        canvas.style.transform = `scale(${currentZoom / 100})`;
        canvas.style.transformOrigin = 'top center';
        zoomLevel.textContent = `${currentZoom}%`;
    }

    zoomIn.addEventListener('click', () => updateZoom(10));
    zoomOut.addEventListener('click', () => updateZoom(-10));

    // Formatting commands
    document.querySelectorAll('.format-btn').forEach(btn => {
        btn.addEventListener('mousedown', e => e.preventDefault());
        btn.addEventListener('click', () => {
            const cmd = btn.dataset.cmd;
            document.execCommand(cmd, false, null);
            updateToolbarState();
        });
    });

    // Font Family
    document.getElementById('fontFamilySelect').addEventListener('change', (e) => {
        const family = e.target.value;
        canvas.style.fontFamily = family;
        const walker = document.createTreeWalker(canvas, NodeFilter.SHOW_ELEMENT);
        let node;
        while(node = walker.nextNode()) {
            if(node.style) node.style.fontFamily = family;
        }
    });

    // Text Color
    document.getElementById('textColorInput').addEventListener('input', (e) => {
        canvas.focus();
        document.execCommand('foreColor', false, e.target.value);
    });

    // Theme Color
    document.getElementById('themeColorInput').addEventListener('input', (e) => {
        const color = e.target.value;
        const hexRe = /#(?:9c2920|b83228|2563eb|1e40af|be123c|7c3aed|db2777|dc2626|ea580c|16a34a|0891b2|374151)/gi;
        const rgbRe = /rgb\(\s*(?:156,\s*41,\s*32|37,\s*99,\s*235|30,\s*64,\s*175)\s*\)/gi;

        canvas.querySelectorAll('[style]').forEach(el => {
            let s = el.getAttribute('style') || '';
            s = s.replace(hexRe, color).replace(rgbRe, color);
            el.setAttribute('style', s);
        });
    });

    // Insert Elements
    document.getElementById('btnInsertHR').addEventListener('click', () => {
        document.execCommand('insertHorizontalRule', false, null);
    });

    document.getElementById('btnInsertTable').addEventListener('click', () => {
        let html = '<table style="width:100%;border-collapse:collapse;margin:8px 0;">';
        for(let r = 0; r < 3; r++) {
            html += '<tr>';
            for(let c = 0; c < 3; c++) {
                html += `<td style="border:1px solid #d1d5db;padding:6px 10px;font-size:13px;">${r===0?`<strong>Colonne ${c+1}</strong>`:'&nbsp;'}</td>`;
            }
            html += '</tr>';
        }
        html += '</table>';
        canvas.focus();
        document.execCommand('insertHTML', false, html);
    });

    // Image Upload & Manipulation
    document.getElementById('btnInsertImage').addEventListener('click', () => {
        currentPhotoTarget = null;
        imageUploadInput.click();
    });

    imageUploadInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = ev => {
            if (currentPhotoTarget) {
                currentPhotoTarget.style.backgroundImage = 'none';
                let img = currentPhotoTarget.querySelector('img.profile-inserted');
                if(!img) {
                    img = document.createElement('img');
                    img.className = 'profile-inserted';
                    Object.assign(img.style, { position:'absolute', maxWidth:'none', pointerEvents:'none', zIndex:'0' });
                    currentPhotoTarget.appendChild(img);
                }
                const span = currentPhotoTarget.querySelector('span');
                if(span) span.style.display = 'none';

                img.onload = () => {
                    const sz = 160;
                    const ratio = Math.max(sz/img.naturalWidth, sz/img.naturalHeight);
                    const w = img.naturalWidth * ratio, h = img.naturalHeight * ratio;
                    const l = (sz-w)/2, t = (sz-h)/2;
                    Object.assign(img.style, { width:`${w}px`, height:`${h}px`, left:`${l}px`, top:`${t}px` });
                    Object.assign(currentPhotoTarget.dataset, { imgW:w, imgH:h, imgL:l, imgT:t });
                };
                img.src = ev.target.result;
            } else {
                const tag = `<img src="${ev.target.result}" style="max-width:100%;display:block;margin:8px auto;border-radius:4px;">`;
                canvas.focus();
                document.execCommand('insertHTML', false, tag);
            }
        };
        reader.readAsDataURL(file);
        e.target.value = '';
    });

    // Profile photo click detection
    canvas.addEventListener('click', e => {
        if (isDraggingImage) return;
        const pc = e.target.closest('#cvProfilePhoto');
        if (pc) { 
            currentPhotoTarget = pc; 
            imageUploadInput.click(); 
        }
    });

    // Image dragging within profile circle
    canvas.addEventListener('mousedown', e => {
        const pc = e.target.closest('#cvProfilePhoto');
        if (!pc || !pc.querySelector('img.profile-inserted')) return;
        if (e.button === 0) {
            isDraggingImage = true;
            currentPhotoTarget = pc;
            imgDragStartX = e.clientX;
            imgDragStartY = e.clientY;
        }
    });

    document.addEventListener('mousemove', e => {
        if (!isDraggingImage || !currentPhotoTarget) return;
        const dx = (e.clientX - imgDragStartX);
        const dy = (e.clientY - imgDragStartY);
        let l = parseFloat(currentPhotoTarget.dataset.imgL) || 0;
        let t = parseFloat(currentPhotoTarget.dataset.imgT) || 0;
        const nl = l + dx, nt = t + dy;
        const img = currentPhotoTarget.querySelector('img.profile-inserted');
        if(img) { 
            img.style.left = `${nl}px`; 
            img.style.top = `${nt}px`; 
        }
        currentPhotoTarget.dataset.imgL = nl;
        currentPhotoTarget.dataset.imgT = nt;
        imgDragStartX = e.clientX;
        imgDragStartY = e.clientY;
    });

    document.addEventListener('mouseup', () => { 
        if(isDraggingImage) {
            setTimeout(()=>isDraggingImage=false, 50); 
        }
    });

    // Auto-fill variables
    function initAutoFill() {
        let html = canvas.innerHTML;
        const name  = "{{ Auth::user() ? Auth::user()->name : 'Utilisateur' }}";
        const email = "{{ Auth::user() ? Auth::user()->email : 'email@exemple.com' }}";
        html = html
            .replace(/\[Votre Nom Complet\]/g, name)
            .replace(/\[Votre Nom\]/g, name)
            .replace(/email@exemple\.com/g, email);
        canvas.innerHTML = html;
    }
    initAutoFill();

    // Toolbar state sync
    function updateToolbarState() {
        ['bold','italic','underline','strikeThrough','justifyLeft','justifyCenter','justifyRight','justifyFull',
         'insertUnorderedList','insertOrderedList'].forEach(cmd => {
            const active = document.queryCommandState(cmd);
            document.querySelectorAll(`.format-btn[data-cmd="${cmd}"]`).forEach(btn => {
                btn.classList.toggle('active', active);
            });
        });
    }

    canvas.addEventListener('keyup', updateToolbarState);
    canvas.addEventListener('mouseup', updateToolbarState);

    // Preview button
    document.getElementById('btnPreview').addEventListener('click', () => {
        const previewWindow = window.open('', '_blank');
        previewWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Apercu - ${document.getElementById('docNameInput').value}</title>
                <style>
                    body { margin: 0; padding: 40px; background: #f5f5f5; display: flex; justify-content: center; }
                    .preview-doc { background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.15); }
                </style>
            </head>
            <body>
                <div class="preview-doc">${canvas.innerHTML}</div>
            </body>
            </html>
        `);
        previewWindow.document.close();
    });

    // Export functionality
    window.exportDoc = async function(format) {
        exportMenu.classList.remove('show');
        
        const originalCanvas = document.getElementById('documentCanvas');
        
        // Save original styles
        const oldTransform = originalCanvas.style.transform;
        const oldBoxShadow = originalCanvas.style.boxShadow;
        
        // Reset styles for a clean capture
        originalCanvas.style.transform = 'none';
        originalCanvas.style.boxShadow = 'none';
        
        const isBanner = originalCanvas.style.width && originalCanvas.style.width.includes('1584px');
        
        try {
            // Options for html-to-image
            const scale = 2;
            const options = {
                quality: 0.98,
                pixelRatio: scale,
                backgroundColor: '#ffffff',
                style: {
                    transform: 'none',
                    boxShadow: 'none'
                }
            };
            
            // Generate data URL using html-to-image
            let dataUrl;
            if (format === 'jpeg' || format === 'jpg') {
                dataUrl = await htmlToImage.toJpeg(originalCanvas, options);
            } else {
                dataUrl = await htmlToImage.toPng(originalCanvas, options);
            }

            const filename = `${document.getElementById('docNameInput').value || 'document'}-${Date.now()}`;

            if (format === 'pdf') {
                const { jsPDF } = window.jspdf;
                
                // Convert approx sizes to mm
                const docWidth = isBanner ? 419 : 210;
                const docHeight = isBanner ? 104 : 297;
                const orientation = isBanner ? 'l' : 'p';
                
                const pdf = new jsPDF({
                    orientation: orientation,
                    unit: 'mm',
                    format: [docWidth, docHeight]
                });
                
                // Add the image perfectly filling the page
                pdf.addImage(dataUrl, format === 'jpeg' ? 'JPEG' : 'PNG', 0, 0, docWidth, docHeight);
                pdf.save(`${filename}.pdf`);
            } else {
                const a = document.createElement('a');
                a.download = `${filename}.${format === 'jpeg' ? 'jpg' : format}`;
                a.href = dataUrl;
                a.click();
            }
        } catch (err) {
            console.error(err);
            alert("Erreur lors de l'exportation avec le nouveau moteur.");
        } finally {
            // Restore styles
            originalCanvas.style.transform = oldTransform;
            originalCanvas.style.boxShadow = oldBoxShadow;
        }
    };

    // Keyboard zoom shortcuts
    document.addEventListener('keydown', (e) => {
        if (e.ctrlKey || e.metaKey) {
            if (e.key === '=' || e.key === '+') {
                e.preventDefault();
                updateZoom(10);
            } else if (e.key === '-') {
                e.preventDefault();
                updateZoom(-10);
            } else if (e.key === '0') {
                e.preventDefault();
                currentZoom = 100;
                canvas.style.transform = 'scale(1)';
                zoomLevel.textContent = '100%';
            }
        }
    });
</script>
@endsection
