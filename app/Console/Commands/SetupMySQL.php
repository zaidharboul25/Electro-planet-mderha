<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetupMySQL extends Command
{
    protected $signature = 'db:setup-mysql';
    protected $description = 'Setup MySQL configuration';

    public function handle()
    {
        $this->info('Configuration de MySQL...');
        
        // Lire le fichier .env
        $envPath = base_path('.env');
        $envContent = File::get($envPath);
        
        // Modifier les paramètres de base de données
        $envContent = preg_replace('/DB_CONNECTION=.*/', 'DB_CONNECTION=mysql', $envContent);
        $envContent = preg_replace('/DB_HOST=.*/', 'DB_HOST=127.0.0.1', $envContent);
        $envContent = preg_replace('/DB_PORT=.*/', 'DB_PORT=3306', $envContent);
        $envContent = preg_replace('/DB_DATABASE=.*/', 'DB_DATABASE=ecommerce', $envContent);
        $envContent = preg_replace('/DB_USERNAME=.*/', 'DB_USERNAME=root', $envContent);
        $envContent = preg_replace('/DB_PASSWORD=.*/', 'DB_PASSWORD=', $envContent);
        
        // Écrire le fichier .env modifié
        File::put($envPath, $envContent);
        
        $this->info('✅ Configuration MySQL appliquée');
        $this->info('Base de données: ecommerce');
        $this->info('Utilisateur: root');
        $this->info('Mot de passe: (vide)');
        
        // Vider le cache de configuration
        $this->call('config:clear');
        
        $this->info('✅ Cache de configuration vidé');
    }
}
