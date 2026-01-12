📘 GUIDE COMPLET - DÉPLOYER VOTRE APP LARAVEL SUR GITHUB
========================================================

Votre app Laravel est prête à être déployée sur GitHub! 🚀

ÉTAPE 1️⃣ : CRÉER UN REPOSITORY GITHUB
======================================

1. Allez sur https://github.com
2. Connectez-vous à votre compte
3. Cliquez sur le "+" en haut à droite → "New repository"
4. Remplissez les informations:
   
   Repository name:     myapp-laravel
   Description:         Mon application Laravel
   Visibility:          Public OU Private
   
5. ⚠️ NE COCHEZ PAS "Initialize this repository with a README"
6. Cliquez "Create repository"

ÉTAPE 2️⃣ : VOUS VERREZ UNE PAGE AVEC DEUX OPTIONS
==================================================

GitHub affichera quelque chose comme:

┌─────────────────────────────────────────────────────────┐
│ …or push an existing repository from the command line  │
│                                                         │
│ git remote add origin                                  │
│ https://github.com/VOTRE_USERNAME/myapp-laravel.git   │
│                                                         │
│ git branch -M main                                     │
│ git push -u origin main                               │
└─────────────────────────────────────────────────────────┘

GARDEZ CES COMMANDES! ⭐

ÉTAPE 3️⃣ : EXÉCUTER LE SCRIPT AUTOMATISÉ (RECOMMANDÉ)
======================================================

Ouvrez PowerShell dans C:\xampp\htdocs\myapp et tapez:

    .\deploy-github.ps1

Le script vous demandera:
  - Votre nom d'utilisateur GitHub
  - Le nom du repository

Puis il fera tout automatiquement! ✨

ÉTAPE 4️⃣ : OU MANUELLEMENT AVEC LES COMMANDES
==============================================

Ouvrez PowerShell dans C:\xampp\htdocs\myapp et exécutez:

    git remote add origin https://github.com/VOTRE_USERNAME/myapp-laravel.git
    git branch -M main
    git push -u origin main

REMPLACEZ:
  - VOTRE_USERNAME par votre nom d'utilisateur GitHub
  - myapp-laravel par le nom de votre repository

ÉTAPE 5️⃣ : AUTHENTIFICATION GITHUB
==================================

GitHub vous demandera soit:

❌ OPTION 1 - Par mot de passe (ne marche plus depuis 2021)
   Utilisez un TOKEN PERSONNEL à la place!

✅ OPTION 2 - Par token personnel (RECOMMANDÉ)
   1. Allez sur https://github.com/settings/tokens
   2. Cliquez "Generate new token"
   3. Donnez-lui un nom: "MyApp Laravel"
   4. Cochez "repo" et "user"
   5. Générez et copiez le token
   6. Collez-le à la place du mot de passe dans PowerShell

✅ OPTION 3 - Par SSH (AVANCÉ)
   Si vous avez une clé SSH configurée, utilisez:
   
   git remote set-url origin git@github.com:VOTRE_USERNAME/myapp-laravel.git
   git push -u origin main

ÉTAPE 6️⃣ : VÉRIFICATION
=====================

Allez sur: https://github.com/VOTRE_USERNAME/myapp-laravel

Vous devriez voir:
  ✓ Tous les fichiers de votre app Laravel
  ✓ L'historique des commits
  ✓ La branche "main"

BRAVO! 🎉 Votre app est sur GitHub!

ÉTAPE 7️⃣ : MISE À JOUR FUTURE
=============================

Pour ajouter vos modifications à GitHub:

    cd C:\xampp\htdocs\myapp
    git add .
    git commit -m "Description de vos modifications"
    git push origin main

C'EST TOUT! 🚀

TROUBLESHOOTING
===============

❌ "fatal: 'origin' does not appear to be a 'git' repository"
   → Assurez-vous que vous êtes dans C:\xampp\htdocs\myapp
   → Exécutez: git status

❌ "Permission denied"
   → Utilisez HTTPS au lieu de SSH
   → Ou générez une nouvelle clé SSH

❌ "Authentication failed"
   → Vérifiez votre token personnel
   → Réessayez avec un nouveau token

❌ "branch 'main' does not have all commits"
   → Exécutez: git push -u origin main (avec le -u)

BESOIN D'AIDE?
==============

1. Consultez le fichier GITHUB_DEPLOYMENT.md
2. Lisez le guide: https://docs.github.com/en/get-started
3. Vérifiez vos paramètres GitHub

BON DÉPLOIEMENT! 🚀✨
