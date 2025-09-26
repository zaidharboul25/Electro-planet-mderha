<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TestAdminLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:test-login';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test admin login credentials';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Test de connexion admin...');
        
        // Récupérer l'utilisateur admin
        $user = User::where('email', 'admin@admin.com')->first();
        
        if (!$user) {
            $this->error('❌ Utilisateur admin non trouvé');
            return;
        }
        
        $this->info('✅ Utilisateur admin trouvé: ' . $user->email);
        
        // Tester le mot de passe
        if (Hash::check('admin123', $user->password)) {
            $this->info('✅ Mot de passe correct');
        } else {
            $this->error('❌ Mot de passe incorrect');
            return;
        }
        
        // Tester l'authentification Laravel
        $credentials = [
            'email' => 'admin@admin.com',
            'password' => 'admin123'
        ];
        
        if (Auth::attempt($credentials)) {
            $this->info('✅ Authentification Laravel réussie');
            $this->info('Utilisateur connecté: ' . Auth::user()->name);
            Auth::logout();
        } else {
            $this->error('❌ Échec de l\'authentification Laravel');
        }
        
        // Vérifier la configuration d'authentification
        $this->info('Configuration d\'authentification:');
        $this->info('Guard par défaut: ' . config('auth.defaults.guard'));
        $this->info('Provider: ' . config('auth.guards.web.provider'));
        $this->info('Modèle: ' . config('auth.providers.users.model'));
    }
}
