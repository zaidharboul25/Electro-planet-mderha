# E-Shop Laravel

Une application e-commerce moderne développée avec Laravel, présentant une boutique en ligne pour téléphones, ordinateurs et accessoires technologiques.

## Fonctionnalités

- **Landing Page** : Page d'accueil moderne avec présentation des produits
- **Authentification** : Système de connexion/inscription sécurisé
- **Dashboard** : Espace personnel pour les utilisateurs connectés
- **Gestion des produits** : Affichage des produits avec catégories
- **Design responsive** : Interface adaptée mobile et desktop avec Bootstrap

## Prérequis

- PHP 8.1 ou supérieur
- Composer
- MySQL 5.7 ou supérieur
- Node.js et NPM (optionnel)

## Installation

1. **Cloner le projet**
   ```bash
   git clone <url-du-repo>
   cd ecommerce-app
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configuration de l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configuration de la base de données**
   - Créer une base de données MySQL nommée `ecommerce`
   - Configurer les paramètres dans `.env` :
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerce
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Importer la structure de la base de données**
   ```bash
   mysql -u root -p ecommerce < ecommerce.sql
   ```

6. **Exécuter les seeders (données de test)**
   ```bash
   php artisan db:seed
   ```

7. **Démarrer le serveur de développement**
   ```bash
   php artisan serve
   ```

L'application sera accessible à l'adresse : `http://localhost:8000`

## Utilisation

### Comptes de test

Un compte de test est créé automatiquement :
- **Email** : jean.dupont@example.com
- **Mot de passe** : password123

### Navigation

1. **Page d'accueil** (`/`) : Découvrez les produits et fonctionnalités
2. **Inscription** (`/register`) : Créez un nouveau compte
3. **Connexion** (`/login`) : Connectez-vous à votre compte
4. **Dashboard** (`/dashboard`) : Espace personnel (nécessite une connexion)

## Structure de la base de données

L'application utilise les tables suivantes :
- `Client` : Informations des utilisateurs
- `Category` : Catégories de produits
- `Produit` : Produits de la boutique
- `Commande` : Commandes des clients
- `LigneCommande` : Détails des commandes
- `Payment` : Informations de paiement

## Technologies utilisées

- **Backend** : Laravel 12
- **Frontend** : Blade Templates + Bootstrap 5
- **Base de données** : MySQL
- **Authentification** : Laravel Auth
- **Icons** : Font Awesome

## Fonctionnalités développées

### Pages créées
- ✅ Landing page avec header, produits et footer
- ✅ Page de connexion (login)
- ✅ Page d'inscription (register)
- ✅ Dashboard utilisateur
- ✅ Layout responsive avec Bootstrap

### Contrôleurs
- ✅ `HomeController` : Gestion de la page d'accueil et dashboard
- ✅ `AuthController` : Gestion de l'authentification

### Modèles
- ✅ `Client` : Modèle utilisateur personnalisé
- ✅ `Produit` : Gestion des produits
- ✅ `Category` : Gestion des catégories

### Sécurité
- ✅ Mots de passe hashés avec `Hash::make()`
- ✅ Validation des formulaires
- ✅ Protection CSRF
- ✅ Authentification Laravel

## Personnalisation

### Ajouter de nouveaux produits
Utilisez le seeder `EcommerceSeeder` ou ajoutez directement en base de données.

### Modifier le design
Les templates Blade se trouvent dans `resources/views/` et utilisent Bootstrap pour le styling.

### Configuration
Tous les paramètres sont dans le fichier `.env` et les fichiers de configuration dans `config/`.

## Support

Pour toute question ou problème, consultez la documentation Laravel ou contactez l'équipe de développement.

---

**Développé avec ❤️ en Laravel**