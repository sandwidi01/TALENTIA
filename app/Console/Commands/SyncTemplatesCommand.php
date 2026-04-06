<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Template;

class SyncTemplatesCommand extends Command
{
    protected $signature = 'templates:sync';
    protected $description = 'Scanne storage/app/templates et synchronise la base de donnees';

    public function handle(): int
    {
        $templatesPath = storage_path('app/templates');
        
        if (!File::exists($templatesPath)) {
            $this->error("Le dossier {$templatesPath} n'existe pas.");
            return Command::FAILURE;
        }

        $directories = File::directories($templatesPath);
        $files = File::files($templatesPath);
        $synced = 0;

        // Process directories
        foreach ($directories as $dir) {
            $configPath = $dir . '/config.json';

            if (!File::exists($configPath)) {
                $this->warn("Attention: Pas de config.json dans " . basename($dir));
                continue;
            }

            $config = json_decode(File::get($configPath), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->error("Erreur: config.json invalide (JSON mal formé) dans " . basename($dir));
                continue;
            }

            $name = $config['name'] ?? ucfirst(str_replace('_', ' ', basename($dir)));
            $category = $config['category'] ?? 'Autre';

            $relativePath = 'templates/' . basename($dir) . '/index.php';
            
            $thumbnailPath = null;
            if (File::exists($dir . '/thumbnail.png')) {
                $thumbnailPath = 'templates/' . basename($dir) . '/thumbnail.png';
            } elseif (File::exists($dir . '/thumbnail.jpg')) {
                $thumbnailPath = 'templates/' . basename($dir) . '/thumbnail.jpg';
            }

            Template::updateOrCreate(
                ['name' => $name],
                [
                    'category'  => $category,
                    'file_path' => $relativePath,
                    'thumbnail' => $thumbnailPath,
                    'description' => $config['description'] ?? null,
                    'features' => $config['features'] ?? null,
                ]
            );

            $this->info("Modele (dossier) synchronise : {$name}");
            $synced++;
        }

        // Process single PHP files
        foreach ($files as $file) {
            if ($file->getExtension() === 'php') {
                $name = ucfirst(str_replace(['_', '-'], ' ', pathinfo($file->getFilename(), PATHINFO_FILENAME)));
                $relativePath = 'templates/' . $file->getFilename();

                Template::updateOrCreate(
                    ['file_path' => $relativePath],
                    [
                        'name' => $name,
                        'category' => 'Autre',
                    ]
                );

                $this->info("Modele (fichier) synchronise : {$name}");
                $synced++;
            }
        }

        $this->info("\n{$synced} modele(s) synchronise(s) avec succes.");

        return Command::SUCCESS;
    }
}
