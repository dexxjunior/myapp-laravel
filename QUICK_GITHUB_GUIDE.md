# 🚀 Guide Complet : Pousser GameHub sur GitHub

## ✅ Étape 1 : Créer un dépôt GitHub (5 min)

### A. Aller sur GitHub
1. Ouvrez https://github.com/new
2. Connectez-vous si nécessaire

### B. Remplir les informations
- **Repository name** : `gamehub` (ou votre nom préféré)
- **Description** : `GameHub - Plateforme de jeux vidéo avec Laravel`
- **Visibility** : Public ✅ (recommandé pour showcase) ou Private
- **"Initialize this repository with:"** : NE COCHEZ RIEN ❌

### C. Créer le dépôt
Cliquez sur **"Create repository"** (bouton vert)

---

## ✅ Étape 2 : Configurer et Pousser (2 min)

### Option A : Utiliser le script PowerShell (FACILE ⭐)

```powershell
# Ouvrez PowerShell et naviguez vers le projet
cd c:\xampp\htdocs\myapp

# Lancez le script avec votre username GitHub
.\push-to-github.ps1 -username YOUR_USERNAME
```

**Remplacez `YOUR_USERNAME`** par votre pseudo GitHub (ex: `johnsmith`)

Le script va :
- ✅ Ajouter le remote GitHub
- ✅ Renommer la branche en `main`
- ✅ Pousser tous les fichiers
- ✅ Afficher un résumé

### Option B : Faire manuellement (si le script ne marche pas)

```powershell
cd c:\xampp\htdocs\myapp

# Ajouter le remote (remplacez les valeurs)
git remote add origin https://github.com/YOUR_USERNAME/gamehub.git

# Renommer la branche
git branch -M main

# Pousser
git push -u origin main
```

---

## 🔑 Étape 3 : Authentification GitHub

Si Git demande votre mot de passe :

### Option 1 : Token d'accès personnel (RECOMMANDÉ)

1. Allez sur https://github.com/settings/tokens
2. Cliquez **"Generate new token"** → **"Generate new token (classic)"**
3. Donnez un nom : `GameHub Git Push`
4. Sélectionnez le scope : `repo` (cochez la case)
5. Cliquez **"Generate token"**
6. **COPIEZ le token** (⚠️ vous ne le verrez plus après)
7. Dans PowerShell, quand Git demande le password : **COLLEZ le token**

### Option 2 : Clé SSH (avancé)

Si vous avez déjà SSH configuré, utilisez l'URL SSH :
```
git@github.com:YOUR_USERNAME/gamehub.git
```

---

## ✅ Étape 4 : Vérifier le succès

Après le push, allez sur :
```
https://github.com/YOUR_USERNAME/gamehub
```

Vous devriez voir :
- ✅ Tous vos fichiers
- ✅ Badge "MIT License"
- ✅ README.md affiché
- ✅ Code prêt à être forké

---

## 📝 Pour les commits futurs

Après chaque modification :

```powershell
cd c:\xampp\htdocs\myapp

# Stage les changements
git add .

# Commit
git commit -m "Description claire de vos changements"

# Push
git push
```

---

## 🎯 Commandes Utiles

```powershell
# Voir le statut
git status

# Voir l'historique
git log --oneline

# Voir le remote configuré
git remote -v

# Changer le remote (si erreur)
git remote set-url origin https://github.com/NEW_USERNAME/gamehub.git

# Annuler le dernier commit (avant push)
git reset --soft HEAD~1
```

---

## 🐛 Dépannage

### Erreur : "fatal: not a git repository"
```powershell
cd c:\xampp\htdocs\myapp
```

### Erreur : "remote already exists"
```powershell
git remote remove origin
# Puis relancer le push
```

### Erreur : "Permission denied"
- Vérifiez votre token/SSH
- Allez sur https://github.com/settings/tokens
- Créez un nouveau token

### Erreur : "repository not found"
- Vérifiez que le repo existe : https://github.com/YOUR_USERNAME/gamehub
- Vérifiez votre username

---

## 🎓 Après le push

### Félicitations ! 🎉

Votre projet est maintenant sur GitHub. Vous pouvez :

1. **Partager le lien** : Montrez-le à vos amis
2. **Ajouter un badge** au README
3. **Activer GitHub Pages** pour un site web
4. **Utiliser les Actions CI/CD** (tests auto)
5. **Inviter des collaborateurs**

### Actions CI/CD activées
Un workflow de test est configuré dans `.github/workflows/tests.yml`
Les tests s'exécutent automatiquement sur chaque push !

---

## 📚 Ressources

- [GitHub Docs](https://docs.github.com)
- [Git Tutorial](https://git-scm.com/book)
- [Laravel Deploy](https://laravel.com/docs/deployment)

---

## ❓ Questions ?

1. Vérifiez les [fichiers README](.)
2. Consultez [GitHub Docs](https://docs.github.com)
3. Créez une issue sur GitHub

**Bonne chance ! 🚀**
