# Script pour déposer l'app Laravel sur GitHub

## 📋 Étapes à suivre :

### 1️⃣ Créer un dépôt sur GitHub

1. Allez sur https://github.com
2. Cliquez sur le **+** en haut à droite → "New repository"
3. Remplissez les informations:
   - **Repository name**: `myapp-laravel` (ou un autre nom)
   - **Description**: "Mon application Laravel"
   - **Visibility**: Choisir "Public" ou "Private"
   - **Ne cochez PAS** "Initialize this repository with a README"
4. Cliquez "Create repository"

### 2️⃣ Copier l'URL du repository

Après création, GitHub affiche:
```
https://github.com/VOTRE_USERNAME/myapp-laravel.git
```
Gardez cette URL, vous en aurez besoin!

### 3️⃣ Exécuter les commandes Git

Ouvrez PowerShell dans `C:\xampp\htdocs\myapp` et exécutez:

```powershell
# Ajouter le remote GitHub
git remote add origin https://github.com/VOTRE_USERNAME/myapp-laravel.git

# Renommer la branche en "main"
git branch -M main

# Pousser le code vers GitHub
git push -u origin main
```

**IMPORTANT**: Remplacez `VOTRE_USERNAME` par votre nom d'utilisateur GitHub!

### 4️⃣ Authentification GitHub

Si vous êtes en HTTP, GitHub demandera:
- Votre **nom d'utilisateur GitHub**
- Votre **token personnel** (créé dans Settings → Developer settings → Personal access tokens)

**OU** utilisez SSH:
```powershell
git remote set-url origin git@github.com:VOTRE_USERNAME/myapp-laravel.git
git push -u origin main
```

---

## ✅ Vérification

Après les commandes, allez sur: `https://github.com/VOTRE_USERNAME/myapp-laravel`

Vous devriez voir tous les fichiers de votre app Laravel!

---

## 🔄 Mise à jour future

Pour mettre à jour le repository:

```powershell
cd C:\xampp\htdocs\myapp
git add .
git commit -m "Description des modifications"
git push origin main
```

---

## 📝 Fichiers ignorés

Le `.gitignore` est déjà configuré pour ignorer:
- `/vendor` (dépendances Composer)
- `.env` (variables sensibles)
- `/storage` (fichiers temporaires)
- Autres fichiers sensibles

C'est pour la sécurité! ✓

---

## ❌ Problèmes courants

### "Permission denied" en SSH
→ Vérifiez que votre clé SSH est ajoutée à GitHub

### "Authentication failed" en HTTP
→ Utilisez un token personnelle au lieu du mot de passe

### "fatal: the current branch main has no upstream"
→ Exécutez: `git push -u origin main`

---

Vous êtes prêt! À vous de jouer! 🚀
