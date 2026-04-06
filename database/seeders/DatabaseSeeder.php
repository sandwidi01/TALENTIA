<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Template;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Création de l'admin
        User::create([
            'name' => 'Admin Talentia',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin1234@'),
            'role' => 'admin',
        ]);

        // Création de templates d'exemple (virtuels)
        Template::create([
            'name' => 'CV Minimaliste',
            'category' => 'CV',
            'file_path' => 'templates/cv_minimaliste.php',
        ]);
        
        Template::create([
            'name' => 'Lettre Classique',
            'category' => 'Lettre',
            'file_path' => 'templates/lettre_classique.php',
        ]);

        Template::create([
            'name' => 'Bannière Tech',
            'category' => 'Banniere',
            'file_path' => 'templates/banniere_tech.php',
        ]);
    }
}
