# Guide de mise en ligne sur O2Switch via Git et GitHub

## Étape 1 : Créer un dépôt GitHub

1. Allez sur https://github.com
2. Cliquez sur "New repository"
3. Nommez votre repo : `myapp-laravel`
4. Choisissez "Public" ou "Private"
5. Ne cochez pas "Initialize this repository"
6. Cliquez "Create repository"

## Étape 2 : Connecter votre dépôt local à GitHub

Exécutez ces commandes dans le terminal PowerShell (depuis C:\xampp\htdocs\myapp):

```powershell
git remote add origin https://github.com/VOTRE_USERNAME/myapp-laravel.git
git branch -M main
git push -u origin main
```

**Remarque** : Remplacez `VOTRE_USERNAME` par votre nom d'utilisateur GitHub

## Étape 3 : Configurer O2Switch

1. Connectez-vous à votre compte O2Switch
2. Accédez au panel de contrôle
3. Allez dans l'onglet "Domaines"
4. Créez un sous-domaine pour votre app (ex: laravel.votredomaine.com)
5. Notez les identifiants FTP/SSH fournis

## Étape 4 : Configurer le déploiement via Git

### Option A : SSH (Recommandé)

Sur le serveur O2Switch (via SSH):

```bash
cd /home/votrecompte/www/laravel  # ou selon votre configuration O2Switch
git clone https://github.com/VOTRE_USERNAME/myapp-laravel.git .
composer install --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
```

### Option B : Utiliser les webhooks GitHub

1. Dans votre projet GitHub, allez dans "Settings" > "Webhooks"
2. Ajoutez un webhook pointant vers votre serveur O2Switch
3. Créez un script PHP `deploy.php` sur votre serveur:

```php
<?php
$token = 'votre_token_secret';
if ($_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '' !== 'sha256=' . hash_hmac('sha256', file_get_contents('php://input'), $token)) {
    http_response_code(403);
    exit;
}

$output = shell_exec('cd /path/to/app && git pull origin main 2>&1');
echo $output;
?>
```

## Étape 5 : Configuration du fichier .env sur O2Switch

Créez un fichier `.env` sur le serveur avec:
- DB_HOST = localhost
- DB_DATABASE = votre_bdd
- DB_USERNAME = votre_user
- DB_PASSWORD = votre_password
- APP_KEY = votre_clé_laravel
- APP_URL = https://laravel.votredomaine.com

## Étape 6 : Vérifier les permissions

```bash
chmod -R 755 /path/to/app
chmod -R 777 /path/to/app/storage
chmod -R 777 /path/to/app/bootstrap/cache
```

## Mise à jour future de l'app

```bash
git add .
git commit -m "Description de vos changements"
git push origin main
```

Puis sur O2Switch:
```bash
cd /path/to/app
git pull origin main
composer install
php artisan migrate
```
