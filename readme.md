# 🌟 Talentia

Bienvenue sur le dépôt officiel de **Talentia**, une application web robuste et moderne développée en **Laravel**. 

Talentia a pour objectif de fournir une base solide en combinant la puissance d'un framework back-end éprouvé avec une interface utilisateur dynamique et réactive.

---

## 🛠️ Technologies Utilisées

*   **Backend** : PHP 8, Laravel 11
*   **Frontend** : Blade, Tailwind CSS, JavaScript (Vanilla/ES6)
*   **Base de données** : MySQL
*   **Outils de Build** : Vite.js, Node.js / NPM
*   **Automatisation** : Python (Scripts personnalisés)

---

## 🏗️ Architecture du Projet

L'application suit scrupuleusement le design pattern **MVC (Modèle-Vue-Contrôleur)** inhérent à Laravel :

*   **`app/`** : Logique métier de l'application (Modèles Eloquent, Contrôleurs, Middlewares).
*   **`routes/`** : Définition des endpoints (`web.php` pour les vues, etc.).
*   **`resources/views/`** : Interface utilisateur gérée par le moteur de template **Blade**.
*   **`database/`** : Migrations, seeders et factories pour la structuration et le peuplement de la base de données.
*   **`config/`** : Configuration centralisée de l'application.
*   **`public/`** : Point d'entrée de l'application (`index.php`) et assets accessibles (CSS, JS, images).
*   **`tailwind.config.js` / `vite.config.js`** : Fichiers de configuration pour le design system et l'optimisation des assets front-end.

---

## 🐍 Automatisation avec Python

Bien que le cœur du projet soit en PHP, vous trouverez des scripts Python à la racine (`replace.py`, `revert.py`). 

Ces outils de développement ont été créés pour des besoins de **refactoring massif de l'UI** :
*   Ils parcourent et modifient nos vues front-end en utilisant des expressions régulières avancées.
*   Ils permettent de remplacer intelligemment des couleurs hardcodées par des variables CSS dynamiques, facilitant ainsi la gestion des thèmes (mode clair/sombre).
*   *Note : Ces scripts sont uniquement destinés au développement et ne tournent pas en production.*

---

## 📦 Installation en Local

Suivez ces étapes pour configurer le projet sur votre machine en local :

1. **Cloner le dépôt** :
   ```bash
   git clone https://github.com/sandwidi01/TALENTIA.git
   cd TALENTIA
   ```

2. **Installer les dépendances PHP** :
   ```bash
   composer install
   ```

3. **Installer les dépendances Node.js** :
   ```bash
   npm install
   ```

4. **Configuration de l'environnement** :
   Copiez le fichier d'exemple et générez la clé de l'application :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *N'oubliez pas de configurer vos identifiants de base de données dans le fichier `.env`.*

5. **Lancer les migrations de la base de données** :
   ```bash
   php artisan migrate
   ```

6. **Compiler les assets front-end et lancer le serveur de développement** :
   Ouvrez deux terminaux séparés :
   ```bash
   # Terminal 1 - Serveur local Laravel
   php artisan serve

   # Terminal 2 - Compilation Vite.js
   npm run dev
   ```

---

## 🎯 Conclusion

Talentia n'est pas qu'une simple application, c'est une architecture conçue pour l'évolution, embrassant une culture de l'industrialisation logicielle avec une excellente Expérience Développeur (DX).