# Script PowerShell - Déposer l'app Laravel sur GitHub
# Ce script automatise le processus de mise en ligne

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Déploiement Laravel sur GitHub" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Étape 1 : Récupérer les informations
Write-Host "1️⃣  Informations GitHub" -ForegroundColor Yellow
$githubUsername = Read-Host "Entrez votre nom d'utilisateur GitHub"
$repoName = Read-Host "Entrez le nom du repository (ex: myapp-laravel)"
$repoUrl = "https://github.com/$githubUsername/$repoName.git"

Write-Host ""
Write-Host "2️⃣  Vérification Git" -ForegroundColor Yellow
Write-Host "URL du repository: $repoUrl" -ForegroundColor Green

# Étape 2 : Vérifier si Git est initialisé
if (-not (Test-Path ".git")) {
    Write-Host "❌ Repo Git non initialisé!" -ForegroundColor Red
    Write-Host "Exécutez d'abord: git init" -ForegroundColor Yellow
    exit
}

Write-Host "✓ Git est initialisé" -ForegroundColor Green

# Étape 3 : Ajouter le remote
Write-Host ""
Write-Host "3️⃣  Configuration du remote" -ForegroundColor Yellow
git remote remove origin 2>$null  # Supprimer l'ancien remote s'il existe
git remote add origin $repoUrl

if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Remote GitHub ajouté avec succès" -ForegroundColor Green
} else {
    Write-Host "❌ Erreur lors de l'ajout du remote" -ForegroundColor Red
    exit
}

# Étape 4 : Vérifier la branche
Write-Host ""
Write-Host "4️⃣  Configuration de la branche" -ForegroundColor Yellow
$currentBranch = git rev-parse --abbrev-ref HEAD
Write-Host "Branche actuelle: $currentBranch"

git branch -M main
Write-Host "✓ Branche renommée en 'main'" -ForegroundColor Green

# Étape 5 : Vérifier les changements
Write-Host ""
Write-Host "5️⃣  Vérification des fichiers" -ForegroundColor Yellow
$status = git status -s
if ($status.Count -eq 0) {
    Write-Host "✓ Tous les fichiers sont déjà committé" -ForegroundColor Green
} else {
    Write-Host "⚠️  Fichiers en attente:" -ForegroundColor Yellow
    Write-Host $status
}

# Étape 6 : Pousser vers GitHub
Write-Host ""
Write-Host "6️⃣  Envoi vers GitHub" -ForegroundColor Yellow
Write-Host "Exécution: git push -u origin main" -ForegroundColor Gray

git push -u origin main

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "✅ SUCCESS! Votre app est maintenant sur GitHub!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Voir votre repository: $repoUrl" -ForegroundColor Cyan
    Write-Host ""
} else {
    Write-Host ""
    Write-Host "❌ Erreur lors du push!" -ForegroundColor Red
    Write-Host "Vérifiez vos identifiants GitHub" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Déploiement terminé" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
