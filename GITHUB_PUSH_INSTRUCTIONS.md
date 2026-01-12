# 📤 Instructions pour pousser sur GitHub

## Étape 1 : Créer un dépôt GitHub

1. Allez sur https://github.com/new
2. Remplissez les informations :
   - **Repository name** : `gamehub` (ou le nom que vous préférez)
   - **Description** : `GameHub - Site de jeux vidéo avec Laravel`
   - **Visibility** : Public (recommandé) ou Private
   - **Ne cochez PAS** "Initialize this repository with:"
3. Cliquez sur "Create repository"

## Étape 2 : Configurer le dépôt distant

Copiez-collez cette commande dans PowerShell (remplacez `YOUR_USERNAME` par votre nom d'utilisateur GitHub) :

```powershell
cd c:\xampp\htdocs\myapp
git remote add origin https://github.com/YOUR_USERNAME/gamehub.git
git branch -M main
git push -u origin main
```

## Étape 3 : Authentification GitHub

Si c'est votre première fois, GitHub vous demandera de vous authentifier. Vous avez deux options :

### Option A : Token d'accès personnel (recommandé)
1. Allez sur https://github.com/settings/tokens
2. Cliquez sur "Generate new token" → "Generate new token (classic)"
3. Donnez-lui un nom (ex: "Git Push")
4. Sélectionnez les scopes : `repo`
5. Cliquez sur "Generate token"
6. Copiez le token (vous ne pourrez plus le voir après)
7. Quand Git demande le password, collez le token

### Option B : Clé SSH
1. Allez sur https://github.com/settings/keys
2. Générez une clé SSH (si vous n'en avez pas)
3. Ajoutez-la à GitHub
4. Utilisez l'URL SSH au lieu de HTTPS

## Résultat

Après avoir poussé, votre dépôt sera disponible à :
`https://github.com/YOUR_USERNAME/gamehub`

## Commits ultérieurs

Pour pousser les changements futurs :

```powershell
cd c:\xampp\htdocs\myapp
git add .
git commit -m "Description de vos changements"
git push
```

## Vérifier l'état

Pour voir le statut :
```powershell
git status
git log --oneline
```

Bonne chance ! 🚀
