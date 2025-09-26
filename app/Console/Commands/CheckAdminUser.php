<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class CheckAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:check-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and recreate admin user if needed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Vérification de l\'utilisateur admin...');
        
        // Vérifier si la table users existe
        try {
            $userCount = User::count();
            $this->info("Nombre d'utilisateurs dans la table users: {$userCount}");
        } catch (\Exception $e) {
            $this->error("Erreur lors de l'accès à la table users: " . $e->getMessage());
            return;
        }

        // Vérifier si l'utilisateur admin existe
        $adminUser = User::where('email', 'admin@admin.com')->first();
        
        if ($adminUser) {
            $this->info('Utilisateur admin trouvé:');
            $this->info('ID: ' . $adminUser->id);
            $this->info('Email: ' . $adminUser->email);
            $this->info('Nom: ' . $adminUser->name);
            $this->info('Créé le: ' . $adminUser->created_at);
            
            // Tester le mot de passe
            if (Hash::check('admin123', $adminUser->password)) {
                $this->info('✅ Le mot de passe est correct');
            } else {
                $this->warn('❌ Le mot de passe ne correspond pas, mise à jour...');
                $adminUser->password = Hash::make('admin123');
                $adminUser->save();
                $this->info('✅ Mot de passe mis à jour');
            }
        } else {
            $this->warn('❌ Utilisateur admin non trouvé, création...');
            
            $user = User::create([
                'name' => 'Administrateur',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]);
            
            $this->info('✅ Utilisateur admin créé avec succès !');
        }
        
        $this->info('Identifiants de connexion:');
        $this->info('Email: admin@admin.com');
        $this->info('Mot de passe: admin123');
    }
}
