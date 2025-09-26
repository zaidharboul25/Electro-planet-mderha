<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TestHttpLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:test-http-login';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test HTTP login simulation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Test de connexion HTTP simulé...');
        
        // Simuler une requête HTTP
        $request = new Request();
        $request->merge([
            'email' => 'admin@admin.com',
            'password' => 'admin123'
        ]);
        
        // Valider les données
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);
        
        $this->info('✅ Validation des données réussie');
        
        // Chercher l'utilisateur
        $user = User::where('email', $credentials['email'])->first();
        
        if (!$user) {
            $this->error('❌ Utilisateur non trouvé');
            return;
        }
        
        $this->info('✅ Utilisateur trouvé: ' . $user->email);
        
        // Vérifier le mot de passe
        if (!Hash::check($credentials['password'], $user->password)) {
            $this->error('❌ Mot de passe incorrect');
            return;
        }
        
        $this->info('✅ Mot de passe correct');
        
        // Tester l'authentification
        if (Auth::loginUsingId($user->id)) {
            $this->info('✅ Authentification réussie');
            $this->info('Utilisateur connecté: ' . Auth::user()->name);
            
            // Vérifier si c'est un admin
            if (Auth::user()->email === 'admin@admin.com') {
                $this->info('✅ Utilisateur admin détecté - redirection vers admin.dashboard');
            }
            
            Auth::logout();
        } else {
            $this->error('❌ Échec de l\'authentification');
        }
    }
}
