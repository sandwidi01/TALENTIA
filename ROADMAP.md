# 🗺️ Roadmap Talentia — De projet à produit fini

> Objectif : transformer Talentia en un SaaS professionnel, sécurisé, en ligne, maintenu,
> aux standards des grandes entreprises (sécurité, tests, CI/CD, observabilité, support).
>
> Méthode : on avance **phase par phase**. On ne passe à la suivante que quand la
> "Definition of Done" (DoD) de la phase en cours est remplie.

---

## 🎯 Vision produit

**Talentia** = plateforme web pour créer, personnaliser et exporter des documents
professionnels (CV, lettres de motivation, bannières) à partir de modèles, sans
compétence technique.

- **Cible** : étudiants, chercheurs d'emploi, freelances, PME.
- **Valeur** : modèles pro + édition simple + export PDF/image propre.
- **Modèle économique (à décider)** : freemium (modèles gratuits) + premium (modèles avancés, export sans filigrane, multi-documents).

---

## 🚦 Phase 0 — Cadrage & fondations (Semaine 1)

**But : savoir où on va et figer les règles de travail.**

- [ ] Définir précisément le périmètre du MVP (Minimum Viable Product) à mettre en ligne.
- [ ] Choisir le modèle économique (gratuit / freemium / payant).
- [ ] Mettre en place la discipline Git : branches `main` (prod) + `develop` + branches de feature, commits conventionnels (`feat:`, `fix:`, `chore:`).
- [ ] Créer un board de suivi (GitHub Projects / Trello / Notion) avec ces phases en colonnes.
- [ ] Nettoyer le repo : retirer le dossier `Frontend/` (site aspiré HTTrack = risque juridique de droits d'auteur), retirer `replace.py`/`revert.py` du dépôt principal.
- [ ] Vérifier que `.env` n'est PAS versionné, et faire tourner les clés/secrets.

**DoD :** périmètre MVP écrit, board en place, repo nettoyé, secrets sécurisés.

---

## 🔴 Phase 1 — Stabilisation & sécurité (CRITIQUE, Semaines 2-3)

**But : éliminer les failles bloquantes. RIEN ne va en ligne avant la fin de cette phase.**

- [ ] **Faille RCE** : supprimer le pattern `include $fichier` + `file_put_contents($request->content)` dans `DashboardController`. Un utilisateur ne doit JAMAIS pouvoir écrire/exécuter du code sur le serveur.
- [ ] **Refonte de l'éditeur** : l'édition doit écrire dans la table `documents` (un document par utilisateur, champ `content` JSON), PAS dans le fichier template partagé. Le template reste en lecture seule, propriété de l'admin.
- [ ] Ajouter des **Policies / autorisations** Laravel (un user n'accède qu'à ses propres documents).
- [ ] **Validation stricte** de toutes les entrées (Form Requests).
- [ ] Protéger les uploads (type, taille, stockage hors webroot).
- [ ] Rate limiting sur login/register/contact (anti brute-force et spam).
- [ ] En-têtes de sécurité (CSP, HSTS), désactiver `APP_DEBUG` en prod.
- [ ] Reset de mot de passe + vérification d'email.

**DoD :** audit de sécurité interne passé, plus aucune écriture serveur par l'utilisateur, chaque user isolé de ses données.

---

## 🟢 Phase 2 — Cœur produit & qualité du code (Semaines 4-6)

**But : un produit qui fait bien son métier, proprement codé.**

- [ ] Modèle de données finalisé : `users`, `templates`, `documents`, `categories`, (futur) `subscriptions`.
- [ ] Éditeur de document fonctionnel et fiable (sauvegarde auto, brouillons).
- [ ] **Export PDF / image** propre (ex : `dompdf`, `browsershot`/Puppeteer).
- [ ] Gestion des catégories de modèles, recherche, filtres.
- [ ] Espace utilisateur : liste de "mes documents", duplication, suppression.
- [ ] Refactor : Form Requests, Services, Resources/DTO — séparer la logique des contrôleurs.
- [ ] Standards de code : `Laravel Pint` (formatage) + `Larastan/PHPStan` (analyse statique).

**DoD :** un utilisateur peut créer → éditer → exporter un document de bout en bout, code analysé sans erreur.

---

## 🧪 Phase 3 — Tests automatisés (Semaine 7, en parallèle dès Phase 2)

**But : pouvoir modifier sans rien casser.**

- [ ] Tests de fonctionnalité (Feature) : auth, création/édition/export de document, droits d'accès.
- [ ] Tests unitaires sur la logique métier (services).
- [ ] Objectif de couverture : > 70 % sur le code métier.
- [ ] Remplacer les `ExampleTest` par de vrais tests.

**DoD :** `php artisan test` vert, scénarios critiques couverts.

---

## 🎨 Phase 4 — UX / UI professionnelle (Semaines 8-9)

**But : que ça ait l'air d'un produit, pas d'un projet.**

- [ ] Design system propre et original (pas de template aspiré) : Tailwind + composants réutilisables.
- [ ] Responsive mobile/tablette/desktop, mode clair/sombre.
- [ ] Accessibilité (contrastes, navigation clavier, labels) — viser WCAG AA.
- [ ] Pages publiques soignées : accueil, fonctionnalités, tarifs, FAQ, contact.
- [ ] Mentions légales, CGU, politique de confidentialité (RGPD).

**DoD :** parcours fluide et cohérent, conforme RGPD, audit accessibilité passé.

---

## ⚙️ Phase 5 — DevOps, CI/CD & infrastructure (Semaine 10)

**But : industrialiser le déploiement.**

- [ ] **CI** (GitHub Actions) : à chaque push → Pint + PHPStan + tests automatiquement.
- [ ] Environnements séparés : `local`, `staging`, `production`.
- [ ] Base **MySQL/PostgreSQL** managée en prod (pas SQLite).
- [ ] Stockage fichiers : S3 / équivalent (pas le disque local du serveur).
- [ ] **CD** : déploiement automatisé (Forge / Ploi / Envoyer, ou Docker + VPS).
- [ ] Migrations jouées automatiquement, zero-downtime.
- [ ] Sauvegardes automatiques de la base + fichiers.

**DoD :** un `git push` sur `main` déclenche tests + déploiement en staging, promotion contrôlée en prod.

---

## 🚀 Phase 6 — Mise en ligne (Lancement, Semaine 11)

**But : Talentia accessible au public.**

- [ ] Nom de domaine + HTTPS (Let's Encrypt).
- [ ] Emails transactionnels (Mailgun / Postmark / SES) : inscription, reset, contact.
- [ ] **Observabilité** : monitoring d'erreurs (Sentry), logs centralisés, uptime monitoring.
- [ ] Analytics respectueux (Plausible / Matomo).
- [ ] Tests de charge basiques + checklist de pré-lancement (sécurité, perfs, backup).
- [ ] Soft launch (beta privée) → corrections → lancement public.

**DoD :** site en ligne, stable, monitoré, emails fonctionnels.

---

## 📣 Phase 7 — Communication & croissance (Semaine 12+)

**But : faire connaître le produit.**

- [ ] Landing page orientée conversion + SEO (balises, sitemap, vitesse).
- [ ] Présence : LinkedIn, X, Instagram, Product Hunt, communautés étudiantes.
- [ ] Contenu : tutoriels "Comment faire un bon CV", blog, vidéos courtes.
- [ ] Programme de parrainage / premiers utilisateurs.
- [ ] Collecte de feedback (formulaire, interviews) pour prioriser la suite.

**DoD :** premiers utilisateurs réels, canal de feedback actif.

---

## 🔄 Phase 8 — Maintenance & évolution (en continu)

**But : un produit vivant.**

- [ ] Cycle de releases régulier (ex : toutes les 2 semaines) avec changelog.
- [ ] Mises à jour de sécurité (dépendances Composer/NPM, `composer audit`).
- [ ] Suivi des bugs et support utilisateur.
- [ ] Roadmap produit évolutive selon le feedback (nouveaux modèles, IA de rédaction, collaboration, etc.).
- [ ] Revue de perfs et de coûts d'infra trimestrielle.

**DoD :** processus de mise à jour et de support en place et tenu.

---

## 📌 Priorités immédiates (cette semaine)

1. **Corriger la faille RCE** dans `DashboardController` (Phase 1) — bloquant absolu.
2. **Refondre l'éditeur** pour utiliser la table `documents` par utilisateur.
3. **Nettoyer le repo** (dossier `Frontend/` aspiré, secrets).
4. Mettre en place le **board de suivi** et la **discipline Git**.

> Règle d'or : on ne met jamais en ligne un produit avec une faille critique connue.
> Sécurité et architecture d'abord, fonctionnalités ensuite, marketing en dernier.
