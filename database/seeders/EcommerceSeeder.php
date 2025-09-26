<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Produit;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class EcommerceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si les tables existent avant d'insérer des données
        try {
            // Créer des catégories
            $categories = [
                ['name' => 'Téléphones', 'parent_id' => null],
                ['name' => 'Ordinateurs', 'parent_id' => null],
                ['name' => 'Accessoires', 'parent_id' => null],
                ['name' => 'Smartphones', 'parent_id' => 1],
                ['name' => 'Laptops', 'parent_id' => 2],
                ['name' => 'Desktops', 'parent_id' => 2],
            ];

            foreach ($categories as $category) {
                Category::create($category);
            }

            // Créer des produits
            $produits = [
                [
                    'nom' => 'iPhone 15 Pro',
                    'description' => 'Le dernier iPhone avec puce A17 Pro, caméra 48MP et design en titane.',
                    'prix' => 1199.99,
                    'stock' => 25,
                    'categorie' => 4
                ],
                [
                    'nom' => 'Samsung Galaxy S24',
                    'description' => 'Smartphone Android haut de gamme avec écran AMOLED 6.2 pouces.',
                    'prix' => 999.99,
                    'stock' => 30,
                    'categorie' => 4
                ],
                [
                    'nom' => 'MacBook Pro 14"',
                    'description' => 'Laptop professionnel avec puce M3 Pro et écran Liquid Retina XDR.',
                    'prix' => 2199.99,
                    'stock' => 15,
                    'categorie' => 5
                ],
                [
                    'nom' => 'Dell XPS 13',
                    'description' => 'Ultrabook Windows avec processeur Intel Core i7 et écran 13.4 pouces.',
                    'prix' => 1299.99,
                    'stock' => 20,
                    'categorie' => 5
                ],
                [
                    'nom' => 'AirPods Pro 2',
                    'description' => 'Écouteurs sans fil avec réduction de bruit active et spatial audio.',
                    'prix' => 249.99,
                    'stock' => 50,
                    'categorie' => 3
                ],
                [
                    'nom' => 'Magic Mouse',
                    'description' => 'Souris sans fil rechargeable avec surface multi-touch.',
                    'prix' => 79.99,
                    'stock' => 40,
                    'categorie' => 3
                ]
            ];

            foreach ($produits as $produit) {
                Produit::create($produit);
            }

            // Créer un client de test
            Client::create([
                'nom' => 'Dupont',
                'prenom' => 'Jean',
                'email' => 'jean.dupont@example.com',
                'telephone' => '0123456789',
                'adresse' => '123 Rue de la Paix, 75001 Paris',
                'mot_de_passe' => Hash::make('password123')
            ]);

            echo "Données de test ajoutées avec succès !\n";
        } catch (\Exception $e) {
            echo "Erreur lors de l'ajout des données : " . $e->getMessage() . "\n";
            echo "Veuillez d'abord importer le fichier ecommerce.sql dans votre base de données MySQL.\n";
        }
    }
}
