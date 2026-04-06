@extends('layouts.app')

@section('content')
<style>
    /* ══════════════════════════════════════════════════════════════
       TALENTIA ADMIN — Premium Dashboard
       Design System Coherent avec l'ensemble de la plateforme
    ══════════════════════════════════════════════════════════════ */

    :root {
        --ink: #07070c;
        --ink-light: #0f0f14;
        --ink-lighter: #16161d;
        --chalk: #f0ede8;
        --chalk-muted: #a8a5a0;
        --rust: #9c2920;
        --rust-light: #b83228;
        --rust-glow: rgba(156, 41, 32, 0.4);
        --success: #22c55e;
        --success-muted: rgba(34, 197, 94, 0.15);
        --danger: #ef4444;
        --danger-muted: rgba(239, 68, 68, 0.15);
    }

    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap');

    /* ─────────────────────────────────────────────────────────────
       Container Principal
    ───────────────────────────────────────────────────────────── */
    .admin-container {
        background: var(--ink);
        min-height: calc(100vh - 72px);
        position: relative;
        overflow: hidden;
    }

    /* Grille architecturale */
    .admin-container::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(to right, rgba(156, 41, 32, 0.03) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(240, 237, 232, 0.02) 1px, transparent 1px);
        background-size: 80px 80px;
        mask-image: radial-gradient(ellipse at top, rgba(0,0,0,0.6), transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    /* Halo lumineux ambient */
    .admin-container::after {
        content: "";
        position: absolute;
        top: -200px;
        right: -200px;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, var(--rust-glow) 0%, transparent 70%);
        opacity: 0.3;
        pointer-events: none;
        z-index: 0;
    }

    .admin-content {
        position: relative;
        z-index: 1;
    }

    /* ─────────────────────────────────────────────────────────────
       Header Section
    ───────────────────────────────────────────────────────────── */
    .admin-header {
        position: relative;
        padding: 3rem 0;
        border-bottom: 1px solid rgba(240, 237, 232, 0.06);
    }

    .admin-header::before {
        content: "A";
        position: absolute;
        top: -40px;
        right: 0;
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(200px, 25vw, 350px);
        font-weight: 700;
        color: rgba(156, 41, 32, 0.04);
        line-height: 1;
        pointer-events: none;
        z-index: 0;
    }

    .header-content {
        position: relative;
        z-index: 1;
    }

    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--success-muted);
        border: 1px solid rgba(34, 197, 94, 0.3);
        color: #86efac;
        padding: 0.5rem 1rem;
        border-radius: 100px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .admin-badge i {
        font-size: 0.85rem;
    }

    .admin-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 600;
        color: var(--chalk);
        letter-spacing: -0.03em;
        line-height: 1.1;
        margin: 1rem 0 0.5rem;
    }

    .admin-title span {
        color: var(--rust);
        font-style: italic;
    }

    .admin-subtitle {
        font-family: 'DM Sans', sans-serif;
        font-size: 1rem;
        color: var(--chalk-muted);
        max-width: 500px;
    }

    .admin-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        background: var(--rust);
        border: none;
        border-radius: 100px;
        color: var(--chalk);
        font-family: 'DM Sans', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 1rem 2rem;
        text-decoration: none;
        box-shadow: 
            0 4px 20px var(--rust-glow),
            inset 0 1px 0 rgba(255,255,255,0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .admin-add-btn::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .admin-add-btn:hover {
        transform: translateY(-3px);
        box-shadow: 
            0 8px 30px var(--rust-glow),
            inset 0 1px 0 rgba(255,255,255,0.15);
        color: var(--chalk);
    }

    .admin-add-btn:hover::before {
        opacity: 1;
    }

    /* ─────────────────────────────────────────────────────────────
       Alert Success
    ───────────────────────────────────────────────────────────── */
    .admin-alert {
        background: var(--success-muted);
        border: 1px solid rgba(34, 197, 94, 0.3);
        border-left: 4px solid var(--success);
        border-radius: 12px;
        color: #86efac;
        padding: 1.25rem 1.5rem;
        font-family: 'DM Sans', sans-serif;
        margin-top: 2rem;
    }

    .admin-alert i {
        color: var(--success);
    }

    /* ─────────────────────────────────────────────────────────────
       Stats Cards
    ───────────────────────────────────────────────────────────── */
    .stats-section {
        padding: 3rem 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }

    @media (max-width: 991px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card {
        background: var(--ink-light);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 20px;
        padding: 2rem;
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 3px;
        height: 0;
        background: var(--rust);
        transition: height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: rgba(156, 41, 32, 0.3);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .stat-card:hover::before {
        height: 100%;
    }

    .stat-icon {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        width: 56px;
        height: 56px;
        background: rgba(156, 41, 32, 0.1);
        border: 1px solid rgba(156, 41, 32, 0.2);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rust);
        font-size: 1.5rem;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        background: var(--rust);
        color: var(--chalk);
        transform: scale(1.05);
    }

    .stat-label {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--chalk-muted);
        letter-spacing: 0.15em;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
    }

    .stat-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2.5rem, 4vw, 3.5rem);
        font-weight: 700;
        color: var(--chalk);
        letter-spacing: -0.03em;
        line-height: 1;
    }

    .stat-value.danger {
        color: var(--danger);
    }

    /* ─────────────────────────────────────────────────────────────
       Section Headers
    ───────────────────────────────────────────────────────────── */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(240, 237, 232, 0.06);
    }

    .section-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--chalk);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-title i {
        color: var(--rust);
        font-size: 1.25rem;
    }

    .unread-badge {
        background: var(--danger);
        color: white;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 100px;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }

    /* ─────────────────────────────────────────────────────────────
       Table Card
    ───────────────────────────────────────────────────────────── */
    .table-card {
        background: var(--ink-light);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .table-card-header {
        background: var(--ink-lighter);
        border-bottom: 1px solid rgba(240, 237, 232, 0.06);
        padding: 1.25rem 1.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .table-card-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--chalk);
        margin: 0;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'DM Sans', sans-serif;
    }

    .admin-table thead th {
        background: transparent;
        color: var(--chalk-muted);
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid rgba(240, 237, 232, 0.06);
        text-align: left;
    }

    .admin-table tbody td {
        padding: 1.25rem;
        border-bottom: 1px solid rgba(240, 237, 232, 0.04);
        vertical-align: middle;
        color: var(--chalk);
    }

    .admin-table tbody tr {
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .admin-table tbody tr:hover {
        background: rgba(156, 41, 32, 0.05);
        border-left-color: var(--rust);
    }

    .admin-table tbody tr.unread {
        background: rgba(156, 41, 32, 0.08);
        border-left-color: var(--rust);
    }

    /* Avatar */
    .user-avatar {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, var(--rust) 0%, var(--rust-light) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--chalk);
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .user-avatar.muted {
        background: var(--ink-lighter);
        border: 1px solid rgba(240, 237, 232, 0.1);
        color: var(--chalk-muted);
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .user-name {
        font-weight: 600;
        color: var(--chalk);
        margin-bottom: 0.15rem;
    }

    .user-email {
        font-size: 0.85rem;
        color: var(--chalk-muted);
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.9rem;
        border-radius: 100px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-badge.online {
        background: var(--success-muted);
        border: 1px solid rgba(34, 197, 94, 0.3);
        color: #86efac;
    }

    .status-badge.offline {
        background: rgba(240, 237, 232, 0.05);
        border: 1px solid rgba(240, 237, 232, 0.1);
        color: var(--chalk-muted);
    }

    .status-badge i {
        font-size: 0.5rem;
    }

    .time-badge {
        background: var(--ink-lighter);
        border: 1px solid rgba(240, 237, 232, 0.08);
        color: var(--chalk-muted);
        padding: 0.35rem 0.75rem;
        border-radius: 100px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .time-badge.new {
        background: rgba(156, 41, 32, 0.15);
        border-color: rgba(156, 41, 32, 0.3);
        color: #f87171;
    }

    .ip-address {
        font-family: 'DM Mono', monospace;
        font-size: 0.85rem;
        color: var(--chalk-muted);
        background: var(--ink-lighter);
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
    }

    /* Action Buttons */
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .action-btn.danger {
        background: var(--danger-muted);
        border-color: rgba(239, 68, 68, 0.2);
        color: #f87171;
    }

    .action-btn.danger:hover {
        background: var(--danger);
        border-color: var(--danger);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }

    .action-btn.primary {
        background: rgba(156, 41, 32, 0.15);
        border-color: rgba(156, 41, 32, 0.2);
        color: var(--rust-light);
    }

    .action-btn.primary:hover {
        background: var(--rust);
        border-color: var(--rust);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px var(--rust-glow);
    }

    .admin-role-badge {
        background: linear-gradient(135deg, var(--rust) 0%, var(--rust-light) 100%);
        color: var(--chalk);
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.4rem 0.9rem;
        border-radius: 100px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--chalk-muted);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    .empty-state h5 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        color: var(--chalk);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        font-size: 0.9rem;
    }

    /* ─────────────────────────────────────────────────────────────
       Templates Grid
    ───────────────────────────────────────────────────────────── */
    .templates-section {
        padding: 2rem 0 3rem;
    }

    .templates-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }

    @media (max-width: 991px) {
        .templates-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575px) {
        .templates-grid {
            grid-template-columns: 1fr;
        }
    }

    .template-card {
        background: var(--ink-light);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .template-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--rust);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .template-card:hover {
        transform: translateY(-6px);
        border-color: rgba(156, 41, 32, 0.3);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
    }

    .template-card:hover::before {
        transform: scaleX(1);
    }

    .template-thumbnail {
        position: relative;
        height: 220px;
        background: var(--ink);
        border-bottom: 1px solid rgba(240, 237, 232, 0.06);
        overflow: hidden;
    }

    .template-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        transition: transform 0.5s ease;
    }

    .template-card:hover .template-thumbnail img {
        transform: scale(1.05);
    }

    .template-thumbnail-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--chalk-muted);
    }

    .template-thumbnail-placeholder i {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        opacity: 0.3;
    }

    .template-thumbnail-placeholder span {
        font-size: 0.85rem;
    }

    .template-delete-btn {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 2;
    }

    .template-body {
        padding: 1.5rem;
    }

    .template-category {
        display: inline-block;
        background: var(--success-muted);
        border: 1px solid rgba(34, 197, 94, 0.3);
        color: #86efac;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border-radius: 100px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.75rem;
    }

    .template-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.35rem;
        font-weight: 600;
        color: var(--chalk);
        margin: 0;
    }

    .template-upload {
        margin-top: 1.25rem;
        padding-top: 1.25rem;
        border-top: 1px solid rgba(240, 237, 232, 0.06);
    }

    .template-upload-form {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .template-upload-form input[type="file"] {
        flex: 1;
        background: var(--ink);
        border: 1px solid rgba(240, 237, 232, 0.1);
        border-radius: 10px;
        color: var(--chalk);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
        transition: border-color 0.3s ease;
    }

    .template-upload-form input[type="file"]:focus {
        outline: none;
        border-color: var(--rust);
    }

    .template-upload-form input[type="file"]::file-selector-button {
        display: none;
    }

    .upload-btn {
        width: 38px;
        height: 38px;
        background: var(--rust);
        border: none;
        border-radius: 10px;
        color: var(--chalk);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .upload-btn:hover {
        background: var(--rust-light);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px var(--rust-glow);
    }

    .remove-thumbnail-btn {
        display: block;
        margin-top: 0.75rem;
        background: none;
        border: none;
        color: var(--danger);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.8rem;
        cursor: pointer;
        text-align: right;
        width: 100%;
        padding: 0;
        transition: color 0.3s ease;
    }

    .remove-thumbnail-btn:hover {
        color: #f87171;
    }

    /* ─────────────────────────────────────────────────────────────
       Add Template Form
    ───────────────────────────────────────────────────────────── */
    .add-template-section {
        padding: 3rem 0 4rem;
    }

    .form-card {
        background: var(--ink-light);
        border: 1px solid rgba(240, 237, 232, 0.06);
        border-radius: 24px;
        overflow: hidden;
        position: relative;
    }

    .form-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--rust), var(--rust-light));
    }

    .form-card-header {
        background: var(--ink-lighter);
        border-bottom: 1px solid rgba(240, 237, 232, 0.06);
        padding: 1.5rem 2rem;
    }

    .form-card-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--chalk);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-card-title i {
        color: var(--rust);
    }

    .form-card-body {
        padding: 2.5rem;
    }

    .form-alert-error {
        background: var(--danger-muted);
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-left: 4px solid var(--danger);
        border-radius: 12px;
        color: #fca5a5;
        padding: 1rem 1.25rem;
        margin-bottom: 2rem;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
    }

    .form-alert-error ul {
        margin: 0;
        padding-left: 1.25rem;
    }

    .form-alert-error li {
        margin-bottom: 0.25rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    @media (max-width: 767px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--chalk);
        margin-bottom: 0.75rem;
        letter-spacing: 0.02em;
    }

    .form-input,
    .form-select {
        width: 100%;
        background: var(--ink);
        border: 1px solid rgba(240, 237, 232, 0.1);
        border-radius: 12px;
        color: var(--chalk);
        font-family: 'DM Sans', sans-serif;
        font-size: 0.95rem;
        padding: 0.9rem 1.25rem;
        transition: all 0.3s ease;
    }

    .form-input::placeholder {
        color: var(--chalk-muted);
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--rust);
        box-shadow: 0 0 0 3px var(--rust-glow);
    }

    .form-select option {
        background: var(--ink);
        color: var(--chalk);
    }

    .form-footer {
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(240, 237, 232, 0.06);
        display: flex;
        justify-content: flex-end;
    }

    .submit-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        background: var(--rust);
        border: none;
        border-radius: 100px;
        color: var(--chalk);
        font-family: 'DM Sans', sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 1rem 2.5rem;
        cursor: pointer;
        box-shadow: 
            0 4px 20px var(--rust-glow),
            inset 0 1px 0 rgba(255,255,255,0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 
            0 8px 30px var(--rust-glow),
            inset 0 1px 0 rgba(255,255,255,0.15);
    }

    .submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .submit-btn .spinner-border {
        width: 1rem;
        height: 1rem;
        border-width: 2px;
    }

    /* ─────────────────────────────────────────────────────────────
       Responsive Adjustments
    ───────────────────────────────────────────────────────────── */
    @media (max-width: 991px) {
        .admin-header {
            padding: 2rem 0;
        }
        
        .admin-title {
            font-size: 2rem;
        }
        
        .form-card-body {
            padding: 1.5rem;
        }
    }

    @media (max-width: 767px) {
        .table-responsive {
            margin: 0 -1rem;
        }
        
        .admin-table thead th,
        .admin-table tbody td {
            padding: 1rem 0.75rem;
        }
        
        .user-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            font-size: 0.9rem;
        }
    }

    /* Animation de ligne */
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 4px 20px var(--rust-glow); }
        50% { box-shadow: 0 4px 30px rgba(156, 41, 32, 0.6); }
    }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<div class="admin-container">
    <div class="admin-content">
        <div class="container">
            
            {{-- Header --}}
            <header class="admin-header">
                <div class="header-content">
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                        <div>
                            <div class="admin-badge">
                                <i class="bi bi-shield-lock-fill"></i>
                                Acces Administrateur
                            </div>
                            <h1 class="admin-title">Supervision <span>Plateforme</span></h1>
                            <p class="admin-subtitle">
                                Gerez les utilisateurs, les modeles et les messages de la plateforme Talentia.
                            </p>
                        </div>
                        <a href="#addTemplateSection" class="admin-add-btn">
                            <i class="bi bi-plus-lg"></i>
                            Nouveau Modele
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="admin-alert d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                </div>
            </header>

            {{-- Stats Section --}}
            <section class="stats-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <p class="stat-label">Utilisateurs inscrits</p>
                        <h2 class="stat-value">{{ $usersCount }}</h2>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <p class="stat-label">Modeles disponibles</p>
                        <h2 class="stat-value">{{ $templatesCount }}</h2>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <p class="stat-label">Messages non lus</p>
                        <h2 class="stat-value {{ $unreadMessagesCount > 0 ? 'danger' : '' }}">{{ $unreadMessagesCount }}</h2>
                    </div>
                </div>
            </section>

            {{-- Messages Section --}}
            <section class="messages-section">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="bi bi-inbox-fill"></i>
                        Boite de Reception
                    </h3>
                    @if($unreadMessagesCount > 0)
                        <span class="unread-badge">{{ $unreadMessagesCount }} non lu(s)</span>
                    @endif
                </div>

                <div class="table-card">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th style="width: 25%;" class="ps-4">Expediteur</th>
                                    <th style="width: 40%;">Sujet & Message</th>
                                    <th style="width: 15%;">Date</th>
                                    <th style="width: 20%;" class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($messages as $msg)
                                    <tr class="{{ !$msg->is_read ? 'unread' : '' }}">
                                        <td class="ps-4">
                                            <div class="user-info">
                                                <div class="user-avatar {{ $msg->is_read ? 'muted' : '' }}">
                                                    {{ strtoupper(substr($msg->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="user-name">{{ $msg->name }}</div>
                                                    <div class="user-email">{{ $msg->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold mb-1" style="color: var(--chalk);">{{ $msg->subject }}</div>
                                            <div class="text-truncate" style="max-width: 350px; color: var(--chalk-muted); font-size: 0.9rem;">
                                                {{ $msg->message }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="time-badge {{ !$msg->is_read ? 'new' : '' }}">
                                                {{ $msg->created_at->diffForHumans() }}
                                            </span>
                                        </td>
                                        <td class="pe-4">
                                            <div class="d-flex justify-content-end gap-2">
                                                @if(!$msg->is_read)
                                                    <form method="POST" action="{{ route('admin.message.read', $msg->id) }}" class="m-0">
                                                        @csrf
                                                        <button type="submit" class="action-btn primary" title="Marquer comme lu">
                                                            <i class="bi bi-check2"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form method="POST" action="{{ route('admin.message.delete', $msg->id) }}" class="m-0" onsubmit="return confirm('Supprimer definitivement ce message ?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="action-btn danger" title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <i class="bi bi-inbox"></i>
                                                <h5>Aucun message</h5>
                                                <p>Votre boite de reception est vide pour le moment.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- Templates Section --}}
            <section class="templates-section">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="bi bi-grid-3x3-gap-fill"></i>
                        Catalogue des Modeles
                    </h3>
                </div>

                <div class="templates-grid">
                    @foreach ($templates as $t)
                        <div class="template-card">
                            <div class="template-thumbnail">
                                @if($t->thumbnail)
                                    <img src="{{ asset('storage/'.$t->thumbnail) }}" alt="{{ $t->name }}">
                                @else
                                    <div class="template-thumbnail-placeholder">
                                        <i class="bi bi-image"></i>
                                        <span>Aucune image</span>
                                    </div>
                                @endif
                                
                                <form method="POST" action="{{ route('admin.template.delete', $t->id) }}" 
                                      onsubmit="return confirm('Supprimer definitivement ce modele ?');" 
                                      class="template-delete-btn">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn danger" title="Supprimer le modele">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <button type="button" class="action-btn primary template-edit-btn" style="position: absolute; top: 1rem; right: 3.5rem; z-index: 2;" title="Modifier le modele" onclick="openEditModal({{ $t->id }})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </div>

                            <div class="template-body">
                                <span class="template-category">{{ $t->category }}</span>
                                <h4 class="template-name">{{ $t->name }}</h4>
                                
                                <div class="template-upload">
                                    <form action="{{ route('admin.template.update_thumbnail', $t->id) }}" method="POST" enctype="multipart/form-data" class="template-upload-form">
                                        @csrf
                                        <input type="file" name="thumbnail" accept="image/*" required>
                                        <button type="submit" class="upload-btn" title="Telecharger">
                                            <i class="bi bi-upload"></i>
                                        </button>
                                    </form>
                                    @if($t->thumbnail)
                                        <form action="{{ route('admin.template.delete_thumbnail', $t->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="remove-thumbnail-btn">
                                                Retirer l'image
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Modals for editing (Placed outside grid for correct fixed positioning) --}}
            @foreach ($templates as $t)
                <div id="editModal-{{ $t->id }}" class="admin-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.85); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(8px);">
                    <div class="form-card" style="width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto; position: relative;">
                        <div class="form-card-header d-flex justify-content-between align-items-center">
                            <h4 class="form-card-title"><i class="bi bi-pencil-square"></i> Modifier {{ $t->name }}</h4>
                            <button type="button" class="btn-close" onclick="closeEditModal({{ $t->id }})" style="background: none; border: none; color: var(--chalk); font-size: 1.5rem; cursor: pointer;">&times;</button>
                        </div>
                        <form method="POST" action="{{ route('admin.template.update', $t->id) }}" class="form-card-body">
                            @csrf @method('PUT')
                            <div class="form-group mb-3">
                                <label class="form-label">Nom du Modele</label>
                                <input type="text" name="name" class="form-input" value="{{ $t->name }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Categorie</label>
                                <select name="category" class="form-select" required>
                                    <option value="CV" {{ $t->category == 'CV' ? 'selected' : '' }}>CV</option>
                                    <option value="Lettre" {{ $t->category == 'Lettre' ? 'selected' : '' }}>Lettre de motivation</option>
                                    <option value="Banniere" {{ $t->category == 'Banniere' ? 'selected' : '' }}>Banniere LinkedIn</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Description pour la previsualisation</label>
                                <textarea name="description" class="form-input" rows="3" placeholder="Ce modele a ete concu par des experts...">{{ $t->description }}</textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Fonctionnalites (Une par ligne)</label>
                                <textarea name="features" class="form-input" rows="4" placeholder="Edition en temps reel&#10;Export PDF...">{{ is_array($t->features) ? implode("\n", $t->features) : '' }}</textarea>
                            </div>
                            <div class="form-footer mt-4 pt-3" style="border-top: 1px solid rgba(240, 237, 232, 0.06); text-align: right;">
                                <button type="button" class="btn btn-secondary me-2" onclick="closeEditModal({{ $t->id }})" style="padding: 0.75rem 1.5rem; border-radius: 100px; background: transparent; color: var(--chalk); border: 1px solid var(--border-medium);">Annuler</button>
                                <button type="submit" class="submit-btn" style="padding: 0.75rem 2rem;">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
            </section>

            {{-- Users Table --}}
            <section class="users-section mb-5">
                <div class="table-card">
                    <div class="table-card-header">
                        <h4 class="table-card-title">
                            <i class="bi bi-people me-2" style="color: var(--rust);"></i>
                            Gestion des Utilisateurs
                        </h4>
                    </div>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th class="ps-4">Utilisateur</th>
                                    <th>Statut</th>
                                    <th>IP Session</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $u)
                                    @php
                                        $userSession = $activeSessions->firstWhere('user_id', $u->id);
                                    @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="user-name">{{ $u->name }}</div>
                                                    <div class="user-email">{{ $u->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($userSession)
                                                <span class="status-badge online">
                                                    <i class="bi bi-circle-fill"></i> En ligne
                                                </span>
                                            @else
                                                <span class="status-badge offline">
                                                    <i class="bi bi-circle"></i> Hors ligne
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="ip-address">{{ $userSession ? $userSession->ip_address : '--' }}</span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            @if($u->role !== 'admin')
                                                <form method="POST" action="{{ route('admin.user.delete', $u->id) }}" 
                                                      class="d-inline" 
                                                      onsubmit="return confirm('Bannir et supprimer cet utilisateur ?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="action-btn danger" title="Supprimer l'utilisateur">
                                                        <i class="bi bi-person-x-fill"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="admin-role-badge">Admin</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- Add Template Form --}}
            <section class="add-template-section" id="addTemplateSection">
                <div class="form-card">
                    <div class="form-card-header">
                        <h4 class="form-card-title">
                            <i class="bi bi-plus-circle-dotted"></i>
                            Ajouter un Nouveau Modele
                        </h4>
                    </div>
                    
                    <form method="POST" action="{{ route('admin.template.store') }}" enctype="multipart/form-data" id="addTemplateForm" class="form-card-body">
                        @csrf
                        
                        @if($errors->any())
                            <div class="form-alert-error">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nom du Modele</label>
                                <input type="text" name="name" class="form-input" placeholder="Ex: CV Minimaliste Noir" value="{{ old('name') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Categorie</label>
                                <select name="category" class="form-select" required>
                                    <option value="CV" {{ old('category') == 'CV' ? 'selected' : '' }}>CV</option>
                                    <option value="Lettre" {{ old('category') == 'Lettre' ? 'selected' : '' }}>Lettre de motivation</option>
                                    <option value="Banniere" {{ old('category') == 'Banniere' ? 'selected' : '' }}>Banniere LinkedIn</option>
                                </select>
                            </div>
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label">Description (Optionnel)</label>
                                <textarea name="description" class="form-input" rows="2" placeholder="Description du modele...">{{ old('description') }}</textarea>
                            </div>
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label">Fonctionnalites (Une par ligne, optionnel)</label>
                                <textarea name="features" class="form-input" rows="3" placeholder="Edition en temps reel&#10;Export PDF / PNG / JPEG&#10;Palette de couleurs sur mesure">{{ old('features') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fichier source PHP</label>
                                <input type="file" name="template_file" class="form-input" accept=".php" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Image d'apercu (Optionnel)</label>
                                <input type="file" name="thumbnail" class="form-input" accept="image/*">
                            </div>
                        </div>

                        <div class="form-footer">
                            <button type="submit" class="submit-btn" id="submitTemplateBtn">
                                <span class="spinner-border d-none" role="status" aria-hidden="true" id="submitTemplateSpinner"></span>
                                <span id="submitTemplateText">Enregistrer le modele</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </div>
</div>

<script>
    let isDragging = false;
    let currentX;
    let currentY;
    let initialX;
    let initialY;
    let xOffset = 0;
    let yOffset = 0;
    let activeModalCard = null;

    function openEditModal(id) {
        const modal = document.getElementById('editModal-' + id);
        if(modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            const card = modal.querySelector('.form-card');
            
            // Reset position
            xOffset = 0;
            yOffset = 0;
            setTranslate(0, 0, card);
            
            // Allow dragging from anywhere on the card on double click
            card.style.cursor = 'grab';
            
            let clickCount = 0;
            let clickTimeout;
            
            card.onmousedown = function(e) {
                // Ignore clicks on inputs, buttons, and textareas to allow normal interaction
                const tagName = e.target.tagName.toLowerCase();
                if (['input', 'textarea', 'button', 'select', 'option'].includes(tagName) || e.target.closest('button')) {
                    return;
                }

                clickCount++;
                if (clickCount === 1) {
                    clickTimeout = setTimeout(function() {
                        clickCount = 0;
                    }, 400); // 400ms to detect double click
                } else if (clickCount === 2) {
                    clearTimeout(clickTimeout);
                    clickCount = 0;
                    
                    // Activate drag on double click
                    activeModalCard = card;
                    initialX = e.clientX - xOffset;
                    initialY = e.clientY - yOffset;
                    
                    isDragging = true;
                    card.style.cursor = 'grabbing';
                    
                    // Prevent text selection while dragging
                    e.preventDefault();
                }
            };
        }
    }

    // Global drag events
    document.addEventListener('mousemove', drag);
    document.addEventListener('mouseup', dragEnd);

    function drag(e) {
        if (isDragging && activeModalCard) {
            e.preventDefault();
            
            currentX = e.clientX - initialX;
            currentY = e.clientY - initialY;

            xOffset = currentX;
            yOffset = currentY;

            setTranslate(currentX, currentY, activeModalCard);
        }
    }

    function dragEnd() {
        if (isDragging && activeModalCard) {
            initialX = currentX;
            initialY = currentY;
            isDragging = false;
            activeModalCard.style.cursor = 'grab';
            activeModalCard = null;
        }
    }

    function setTranslate(xPos, yPos, el) {
        el.style.transform = `translate3d(${xPos}px, ${yPos}px, 0)`;
    }

    function closeEditModal(id) {
        const modal = document.getElementById('editModal-' + id);
        if(modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
            isDragging = false;
            if(activeModalCard) {
                activeModalCard.style.cursor = 'default';
            }
            activeModalCard = null;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('addTemplateForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const btn = document.getElementById('submitTemplateBtn');
                const spinner = document.getElementById('submitTemplateSpinner');
                const text = document.getElementById('submitTemplateText');
                
                if (btn && spinner && text) {
                    btn.disabled = true;
                    spinner.classList.remove('d-none');
                    text.textContent = 'Enregistrement...';
                }
            });
        }
        
        @if($errors->any())
            document.getElementById('addTemplateSection').scrollIntoView({ behavior: 'smooth' });
        @endif
    });
</script>

@endsection
