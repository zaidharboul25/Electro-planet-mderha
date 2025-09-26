<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Vérifier si l'utilisateur existe déjà
        $existingUser = User::where('email', 'admin@admin.com')->first();
        
        if ($existingUser) {
            $this->info('L\'utilisateur admin existe déjà !');
            $this->info('Email: ' . $existingUser->email);
            return;
        }

        // Créer l'utilisateur admin
        $user = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        $this->info('Utilisateur admin créé avec succès !');
        $this->info('Email: admin@admin.com');
        $this->info('Mot de passe: admin123');
    }
}