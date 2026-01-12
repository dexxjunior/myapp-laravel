# 🎮 GameHub - Site de Jeux Vidéo

## Description
GameHub est une plateforme web moderne pour découvrir, explorer et évaluer les meilleurs jeux vidéo. Développé avec Laravel et Tailwind CSS, ce site offre une expérience utilisateur fluide et intuitive.

## Fonctionnalités

### Pour tous les visiteurs
- 🎯 **Catalogue complet** : Parcourez une large collection de jeux vidéo
- 🔍 **Recherche avancée** : Recherchez par titre, genre ou plateforme
- 📊 **Filtrage** : Filtrez par genre, plateforme ou année de sortie
- ⭐ **Notation** : Consultez les évaluations moyennes des jeux
- 🏆 **Jeux en vedette** : Découvrez les meilleurs jeux sélectionnés
- 📱 **Design responsif** : Accédez au site sur tous les appareils

### Pour les utilisateurs connectés
- 💬 **Avis et commentaires** : Partagez vos avis sur les jeux
- ⭐ **Notation personnalisée** : Donnez votre propre note (1-10)
- 👤 **Gestion de profil** : Accédez à votre profil utilisateur

## Installation

### Prérequis
- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL ou SQLite

### Étapes d'installation

1. **Clonez ou accédez au projet**
   ```bash
   cd c:\xampp\htdocs\myapp
   ```

2. **Installez les dépendances PHP**
   ```bash
   composer install
   ```

3. **Installez les dépendances frontend**
   ```bash
   npm install
   ```

4. **Configurez le fichier .env**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Créez la base de données et les tables**
   ```bash
   php artisan migrate
   ```

6. **Remplissez la base de données avec les données de test**
   ```bash
   php artisan db:seed
   ```

7. **Compilez les assets frontend**
   ```bash
   npm run build
   ```
   
   Ou en mode développement avec watch :
   ```bash
   npm run dev
   ```

8. **Démarrez le serveur de développement**
   ```bash
   php artisan serve
   ```

Le site sera accessible à `http://localhost:8000`

## Structure du Projet

```
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── GameController.php      # Gestion des jeux
│   │       └── ReviewController.php    # Gestion des avis
│   └── Models/
│       ├── Game.php                    # Modèle Jeu
│       └── Review.php                  # Modèle Avis
├── database/
│   ├── factories/
│   │   └── GameFactory.php            # Factory pour générer des jeux
│   ├── migrations/
│   │   ├── *_create_games_table.php   # Migration table jeux
│   │   └── *_create_reviews_table.php # Migration table avis
│   └── seeders/
│       └── DatabaseSeeder.php         # Seeder pour les données de test
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php          # Layout principal
│       ├── games/
│       │   ├── index.blade.php        # Liste des jeux
│       │   ├── show.blade.php         # Détails du jeu
│       │   ├── featured.blade.php     # Jeux en vedette
│       │   ├── by-genre.blade.php     # Jeux par genre
│       │   └── by-platform.blade.php  # Jeux par plateforme
│       └── home.blade.php             # Page d'accueil
└── routes/
    └── web.php                         # Routes de l'application
```

## Routes Disponibles

### Routes publiques
- `GET  /` - Page d'accueil
- `GET  /games` - Catalogue des jeux
- `GET  /games/{id}` - Détails d'un jeu
- `GET  /games/featured` - Jeux en vedette
- `GET  /games/genre/{genre}` - Jeux par genre
- `GET  /games/platform/{platform}` - Jeux par plateforme

### Routes protégées (authentifiées)
- `POST /games/{id}/reviews` - Ajouter un avis
- `DELETE /reviews/{id}` - Supprimer un avis

## Modèles de Données

### Game (Jeu)
- `id` - ID unique
- `title` - Titre du jeu
- `description` - Description détaillée
- `platform` - Plateforme (PC, PS5, Xbox, Switch, Mobile)
- `release_year` - Année de sortie
- `genre` - Genre (Action, RPG, Stratégie, etc.)
- `developer` - Développeur
- `publisher` - Éditeur
- `price` - Prix
- `rating` - Note moyenne (0-10)
- `reviews_count` - Nombre d'avis
- `cover_image_url` - URL de la couverture
- `is_featured` - Est-ce un jeu en vedette ?

### Review (Avis)
- `id` - ID unique
- `game_id` - Référence au jeu
- `user_id` - Utilisateur qui a écrit l'avis
- `rating` - Note (1-10)
- `comment` - Commentaire
- `timestamps` - Dates de création/modification

## Utilisation

### Ajouter manuellement des jeux
```bash
php artisan tinker
>>> App\Models\Game::factory(10)->create();
```

### Réinitialiser la base de données
```bash
php artisan migrate:refresh --seed
```

### Serveur de production
Pour déployer sur un serveur (voir fichiers de déploiement) :
- `GITHUB_DEPLOYMENT.md` - Déploiement sur GitHub Pages
- `O2SWITCH_DEPLOYMENT.md` - Déploiement sur O2Switch

## Technologies Utilisées
- **Backend** : Laravel 11
- **Frontend** : Blade, Tailwind CSS
- **Base de données** : MySQL/SQLite
- **Build tool** : Vite
- **Package manager** : Composer, npm

## Licence
© 2025 GameHub. Tous droits réservés.

## Support
Pour toute question ou problème, veuillez contacter : info@gamehub.local
