# Talentia

Plateforme web **gratuite** pour créer, personnaliser et exporter des documents
professionnels (CV, lettres de motivation, bannières) à partir de modèles, sans
compétence technique.

## 🏗️ Architecture (monorepo)

```
Talentia/
├── backend/     → API REST Laravel 11 (PHP 8.4, Sanctum SPA, PostgreSQL)
├── frontend/    → Application Next.js 14 (App Router, TypeScript, Tailwind)
├── docker/      → Dockerfiles & configs (nginx, php-fpm)
├── docker-compose.yml → orchestration locale (postgres + backend + frontend + nginx)
└── _legacy/     → ancien monolithe Laravel+Blade (référence, ignoré par git)
```

## 🧰 Stack

| Couche | Techno | Local | Production (gratuit) |
|---|---|---|---|
| Frontend | Next.js 14 + TypeScript + Tailwind | Docker | Vercel (domaine .com) |
| Backend | Laravel 11 (API REST) | Docker (php-fpm + nginx) | Render / Railway |
| Base de données | PostgreSQL | Docker | Supabase |
| Stockage fichiers | Disque local | Docker volume | Supabase Storage |
| Auth | Laravel Sanctum (SPA, cookies httpOnly) | | |

## 👥 Rôles

- **client** : crée et gère ses propres documents à partir des modèles.
- **admin** : gère les modèles, les catégories, les utilisateurs, les messages de contact.

## 🚀 Démarrage local

> Prérequis : Docker Desktop démarré.

```bash
docker compose up --build
# Frontend : http://localhost:3000
# API      : http://localhost:8001
```

Comptes de démonstration (mot de passe `password`) :
- Admin : `admin@talentia.test`
- Client : `client@talentia.test`

Voir `ROADMAP.md` pour le plan produit détaillé.
