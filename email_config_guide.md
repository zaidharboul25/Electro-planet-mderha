# Configuration Email pour recevoir de vrais emails

## Option 1 : Gmail (Recommandée)

### Étapes :
1. **Activer l'authentification à 2 facteurs** sur votre compte Gmail
2. **Générer un mot de passe d'application** :
   - Aller dans Paramètres Google > Sécurité
   - "Mots de passe d'application" > "Autre (nom personnalisé)"
   - Entrer "Laravel E-commerce" et générer le mot de passe
3. **Modifier le fichier .env** (ou créer un fichier .env.local) :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=mot-de-passe-d-application
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
MAIL_FROM_NAME="Votre Boutique"
```

## Option 2 : Mailtrap (Pour les tests)

### Étapes :
1. Créer un compte sur mailtrap.io
2. Copier les paramètres SMTP
3. Modifier .env :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre-username
MAIL_PASSWORD=votre-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=admin@votreboutique.com
MAIL_FROM_NAME="Votre Boutique"
```

## Option 3 : Garder le système actuel (Logs)

Si vous préférez garder les emails dans les logs pour le développement :
- ✅ Aucune configuration nécessaire
- ✅ Pas de risque d'erreur SMTP
- ✅ Tous les emails sont visibles dans storage/logs/laravel.log
- ❌ Pas d'emails réels dans la boîte

## Pour appliquer les changements :

1. Modifier le fichier .env
2. Exécuter : `php artisan config:clear`
3. Modifier le contrôleur pour supprimer la ligne :
   ```php
   // Supprimer cette ligne dans PaymentController.php
   config(['mail.default' => 'log']);
   ```
4. Tester l'envoi d'email

## Vérification :

Après configuration, les emails seront envoyés à votre vraie boîte email au lieu d'être enregistrés dans les logs.
