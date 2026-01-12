# 🎮 GameHub - Plateforme de Jeux Vidéo

[![Tests](https://github.com/YOUR_USERNAME/gamehub/actions/workflows/tests.yml/badge.svg)](https://github.com/YOUR_USERNAME/gamehub/actions)
[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)](https://www.php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

Une plateforme web moderne pour découvrir, explorer et évaluer les meilleurs jeux vidéo. Construite avec Laravel, Blade et Tailwind CSS.

## ✨ Fonctionnalités

### 🎯 Pour tous les visiteurs
- 📚 Catalogue complet de jeux vidéo
- 🔍 Recherche avancée par titre
- 📊 Filtrage par genre, plateforme et année
- ⭐ Notation et évaluations moyennes
- 🏆 Section jeux en vedette
- 📱 Design responsive et moderne

### 👤 Pour les utilisateurs connectés
- 💬 Écrire et lire des avis
- ⭐ Noter les jeux de 1 à 10
- 📝 Ajouter des commentaires détaillés
- 🗑️ Gérer vos avis

## 🚀 Démarrage Rapide

### Prérequis
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL/SQLite

### Installation

```bash
# Cloner le dépôt
git clone https://github.com/YOUR_USERNAME/gamehub.git
cd gamehub

# Installer les dépendances
composer install
npm install

# Configuration
cp .env.example .env
php artisan key:generate

# Base de données
php artisan migrate --seed

# Build des assets
npm run build

# Lancer le serveur
php artisan serve
```

Accédez au site sur `http://localhost:8000`

## 📁 Structure du Projet

```
GameHub/
├── app/
│   ├── Http/Controllers/
│   │   ├── GameController.php      # Gestion des jeux
│   │   └── ReviewController.php    # Gestion des avis
│   └── Models/
│       ├── Game.php                # Modèle Jeu
│       ├── Review.php              # Modèle Avis
│       └── User.php                # Modèle Utilisateur
├── database/
│   ├── factories/
│   │   └── GameFactory.php         # Factory pour tests
│   ├── migrations/
│   │   ├── *_create_games_table.php
│   │   └── *_create_reviews_table.php
│   └── seeders/
│       └── DatabaseSeeder.php      # Données de test
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php       # Layout principal
│       ├── games/
│       │   ├── index.blade.php     # Catalogue
│       │   ├── show.blade.php      # Détails
│       │   └── ...
│       └── home.blade.php          # Accueil
├── routes/
│   └── web.php                     # Routes
└── public/
    └── index.php                   # Entrée
```

## 📚 Base de Données

### Table `games`
```sql
- id (INT, PK)
- title (VARCHAR)
- description (TEXT)
- platform (VARCHAR) - PC, PS5, Xbox, Switch
- release_year (YEAR)
- genre (VARCHAR) - Action, RPG, Stratégie, etc.
- developer (VARCHAR)
- publisher (VARCHAR)
- price (DECIMAL)
- rating (DECIMAL 0-10)
- reviews_count (INT)
- cover_image_url (TEXT)
- is_featured (BOOLEAN)
- timestamps
```

### Table `reviews`
```sql
- id (INT, PK)
- game_id (INT, FK)
- user_id (INT, FK)
- rating (DECIMAL 1-10)
- comment (TEXT)
- timestamps
```

## 🛣️ Routes

### Publiques
| Méthode | Route | Description |
|---------|-------|-------------|
| GET | `/` | Page d'accueil |
| GET | `/games` | Catalogue des jeux |
| GET | `/games/{id}` | Détails d'un jeu |
| GET | `/games/featured` | Jeux en vedette |
| GET | `/games/genre/{genre}` | Jeux par genre |
| GET | `/games/platform/{platform}` | Jeux par plateforme |

### Authentifiées
| Méthode | Route | Description |
|---------|-------|-------------|
| POST | `/games/{id}/reviews` | Ajouter un avis |
| DELETE | `/reviews/{id}` | Supprimer un avis |

## 🧪 Tests

```bash
# Lancer les tests
php artisan test

# Avec couverture de code
php artisan test --coverage
```

## 🔧 Technologies Utilisées

- **Backend** : [Laravel 11](https://laravel.com)
- **Frontend** : [Blade](https://laravel.com/docs/blade), [Tailwind CSS](https://tailwindcss.com)
- **Base de données** : MySQL / SQLite
- **Build** : [Vite](https://vitejs.dev)
- **Package Manager** : Composer, npm

## 📝 Données de Test

Après la migration avec seed, vous aurez :
- 50 jeux vidéo avec données réalistes
- 11 utilisateurs (email: test@example.com, password: password)
- Notes et avis aléatoires

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Fork le projet
2. Créez une branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📋 Roadmap

- [ ] Système de wishlist
- [ ] Comparaison de jeux
- [ ] Recommandations basées sur l'IA
- [ ] Notifications en temps réel
- [ ] API REST complète
- [ ] Application mobile
- [ ] Intégration avec Steam API
- [ ] Système de récompenses et badges

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 👥 Auteur

**GameHub Dev Team**
- GitHub: [@YOUR_USERNAME](https://github.com/YOUR_USERNAME)

## 📞 Support

Pour toute question ou problème, veuillez :
1. Vérifier les [issues existantes](https://github.com/YOUR_USERNAME/gamehub/issues)
2. Créer une nouvelle [issue](https://github.com/YOUR_USERNAME/gamehub/issues/new)

## 🙏 Remerciements

- [Laravel](https://laravel.com) - Framework PHP
- [Tailwind CSS](https://tailwindcss.com) - Framework CSS
- [Vite](https://vitejs.dev) - Build tool

---

⭐ N'oubliez pas de donner une étoile au projet si vous l'aimez !
