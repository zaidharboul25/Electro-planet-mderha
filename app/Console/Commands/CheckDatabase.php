<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckDatabase extends Command
{
    protected $signature = 'db:check';
    protected $description = 'Check database tables and data';

    public function handle()
    {
        $this->info('Vérification de la base de données...');
        
        // Lister toutes les tables
        try {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table'");
            $this->info('Tables trouvées:');
            foreach ($tables as $table) {
                $this->line('- ' . $table->name);
            }
        } catch (\Exception $e) {
            $this->error('Erreur lors de la récupération des tables: ' . $e->getMessage());
            return;
        }
        
        // Vérifier les données dans chaque table
        $tablesToCheck = ['Client', 'Category', 'Produit', 'Commande', 'LigneCommande', 'Payment'];
        
        foreach ($tablesToCheck as $tableName) {
            try {
                $count = DB::table($tableName)->count();
                $this->info("Table {$tableName}: {$count} enregistrements");
                
                if ($count > 0) {
                    $sample = DB::table($tableName)->limit(3)->get();
                    $this->line("  Exemple de données:");
                    foreach ($sample as $row) {
                        $this->line("    " . json_encode((array)$row));
                    }
                }
            } catch (\Exception $e) {
                $this->warn("Table {$tableName} n'existe pas ou erreur: " . $e->getMessage());
            }
        }
    }
}
