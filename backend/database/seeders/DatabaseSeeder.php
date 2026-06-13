<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // --- Comptes de base ---------------------------------------------
        $admin = User::updateOrCreate(
            ['email' => 'admin@talentia.test'],
            [
                'name' => 'Administrateur Talentia',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $client = User::updateOrCreate(
            ['email' => 'client@talentia.test'],
            [
                'name' => 'Client Démo',
                'password' => Hash::make('password'),
                'role' => 'client',
            ]
        );

        // --- Catégories ---------------------------------------------------
        $cvCat = Category::updateOrCreate(
            ['slug' => 'cv'],
            ['name' => 'CV', 'description' => 'Modèles de curriculum vitae.']
        );

        $lettreCat = Category::updateOrCreate(
            ['slug' => 'lettres'],
            ['name' => 'Lettres de motivation', 'description' => 'Modèles de lettres de motivation.']
        );

        $banniereCat = Category::updateOrCreate(
            ['slug' => 'bannieres'],
            ['name' => 'Bannières', 'description' => 'Bannières pour réseaux sociaux.']
        );

        // --- Modèles de démonstration ------------------------------------
        Template::updateOrCreate(
            ['slug' => 'cv-classique'],
            [
                'category_id' => $cvCat->id,
                'name' => 'CV Classique',
                'description' => 'Un CV sobre et professionnel, idéal pour tous secteurs.',
                'type' => 'cv',
                'is_published' => true,
                'content' => [
                    'sections' => [
                        ['key' => 'identite', 'label' => 'Identité', 'fields' => ['nom', 'titre', 'email', 'telephone']],
                        ['key' => 'experiences', 'label' => 'Expériences', 'fields' => ['poste', 'entreprise', 'periode', 'description']],
                        ['key' => 'formation', 'label' => 'Formation', 'fields' => ['diplome', 'etablissement', 'annee']],
                        ['key' => 'competences', 'label' => 'Compétences', 'fields' => ['liste']],
                    ],
                ],
            ]
        );

        Template::updateOrCreate(
            ['slug' => 'cv-moderne'],
            [
                'category_id' => $cvCat->id,
                'name' => 'CV Moderne',
                'description' => 'Mise en page deux colonnes avec accent de couleur.',
                'type' => 'cv',
                'is_published' => true,
                'content' => [
                    'sections' => [
                        ['key' => 'identite', 'label' => 'Identité', 'fields' => ['nom', 'titre', 'email', 'telephone', 'photo']],
                        ['key' => 'profil', 'label' => 'Profil', 'fields' => ['resume']],
                        ['key' => 'experiences', 'label' => 'Expériences', 'fields' => ['poste', 'entreprise', 'periode', 'description']],
                        ['key' => 'competences', 'label' => 'Compétences', 'fields' => ['liste']],
                    ],
                ],
            ]
        );

        Template::updateOrCreate(
            ['slug' => 'lettre-standard'],
            [
                'category_id' => $lettreCat->id,
                'name' => 'Lettre de motivation standard',
                'description' => 'Structure classique en trois paragraphes.',
                'type' => 'lettre',
                'is_published' => true,
                'content' => [
                    'sections' => [
                        ['key' => 'expediteur', 'label' => 'Expéditeur', 'fields' => ['nom', 'adresse', 'email']],
                        ['key' => 'destinataire', 'label' => 'Destinataire', 'fields' => ['entreprise', 'adresse']],
                        ['key' => 'corps', 'label' => 'Corps de la lettre', 'fields' => ['objet', 'introduction', 'developpement', 'conclusion']],
                    ],
                ],
            ]
        );

        Template::updateOrCreate(
            ['slug' => 'banniere-linkedin'],
            [
                'category_id' => $banniereCat->id,
                'name' => 'Bannière LinkedIn',
                'description' => 'Bannière de profil aux dimensions LinkedIn.',
                'type' => 'banniere',
                'is_published' => true,
                'content' => [
                    'sections' => [
                        ['key' => 'contenu', 'label' => 'Contenu', 'fields' => ['titre', 'sous_titre', 'couleur']],
                    ],
                ],
            ]
        );

        // Document de démo appartenant au client
        $client->documents()->updateOrCreate(
            ['title' => 'Mon premier CV'],
            [
                'template_id' => Template::where('slug', 'cv-classique')->value('id'),
                'content' => ['identite' => ['nom' => 'Client Démo', 'titre' => 'Développeur']],
            ]
        );
    }
}
