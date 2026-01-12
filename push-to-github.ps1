# Script pour pousser le projet GameHub sur GitHub
# Usage: .\push-to-github.ps1 -username YOUR_USERNAME -reponame gamehub -message "Description"

param(
    [string]$username = "",
    [string]$reponame = "gamehub",
    [string]$message = "Update GameHub"
)

# Afficher les instructions si pas de username
if ($username -eq "") {
    Write-Host "`n🎮 Script de Push GameHub sur GitHub" -ForegroundColor Cyan
    Write-Host "`nUsage: .\push-to-github.ps1 -username YOUR_USERNAME [-reponame gamehub] [-message 'Your message']`n" -ForegroundColor Yellow
    Write-Host "Exemples:`n" -ForegroundColor Green
    Write-Host "  .\push-to-github.ps1 -username johnsmith"
    Write-Host "  .\push-to-github.ps1 -username johnsmith -message 'Add new features'"
    Write-Host "  .\push-to-github.ps1 -username johnsmith -reponame my-gamehub`n"
    
    Write-Host "Étapes pour créer le dépôt GitHub:`n" -ForegroundColor Cyan
    Write-Host "1. Allez sur https://github.com/new"
    Write-Host "2. Repository name: $reponame"
    Write-Host "3. Visibility: Public (ou Private)"
    Write-Host "4. Ne cochez PAS 'Initialize repository with:'"
    Write-Host "5. Cliquez Create repository`n" -ForegroundColor Yellow
    
    exit 1
}

# Afficher les infos
Write-Host "`n🚀 Push GameHub sur GitHub" -ForegroundColor Cyan
Write-Host "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" -ForegroundColor Cyan
Write-Host "Username: $username" -ForegroundColor Green
Write-Host "Repository: $reponame" -ForegroundColor Green
Write-Host "Message: $message" -ForegroundColor Green
Write-Host "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━`n" -ForegroundColor Cyan

# Aller au répertoire du projet
cd $PSScriptRoot
$projectPath = Get-Location

if (-not (Test-Path ".git")) {
    Write-Host "❌ Pas de dépôt Git trouvé!" -ForegroundColor Red
    exit 1
}

# Vérifier si remote existe
$remoteUrl = "https://github.com/$username/$reponame.git"
$remoteExists = git remote get-url origin 2>$null

if ($remoteExists -and $remoteExists -ne $remoteUrl) {
    Write-Host "⚠️  Remote existant trouvé: $remoteExists" -ForegroundColor Yellow
    Write-Host "Mise à jour vers: $remoteUrl`n" -ForegroundColor Yellow
    git remote remove origin
}

# Ajouter le remote s'il n'existe pas
if (-not $remoteExists) {
    Write-Host "📌 Ajout du remote..." -ForegroundColor Cyan
    git remote add origin $remoteUrl
    if ($?) {
        Write-Host "✅ Remote ajouté" -ForegroundColor Green
    } else {
        Write-Host "❌ Erreur lors de l'ajout du remote" -ForegroundColor Red
        exit 1
    }
}

# Vérifier la branche
Write-Host "`n📋 Vérification de la branche..." -ForegroundColor Cyan
$currentBranch = git rev-parse --abbrev-ref HEAD
Write-Host "Branche actuelle: $currentBranch" -ForegroundColor Yellow

if ($currentBranch -ne "main" -and $currentBranch -ne "master") {
    Write-Host "Renommage de la branche en 'main'..." -ForegroundColor Yellow
    git branch -M main
    Write-Host "✅ Branche renommée en 'main'" -ForegroundColor Green
}

# Stage les changements
Write-Host "`n📝 Stage des fichiers..." -ForegroundColor Cyan
git add .
if ($?) {
    Write-Host "✅ Fichiers stagés" -ForegroundColor Green
} else {
    Write-Host "❌ Erreur lors du staging" -ForegroundColor Red
    exit 1
}

# Commit si changements
$status = git status --short
if ($status) {
    Write-Host "`n💾 Commit des changements..." -ForegroundColor Cyan
    git commit -m $message
    if ($?) {
        Write-Host "✅ Changements commités" -ForegroundColor Green
    } else {
        Write-Host "⚠️  Pas de changements à commiter" -ForegroundColor Yellow
    }
} else {
    Write-Host "`n⚠️  Aucun changement à commiter" -ForegroundColor Yellow
}

# Push vers GitHub
Write-Host "`n🚀 Push vers GitHub..." -ForegroundColor Cyan
git push -u origin main
if ($?) {
    Write-Host "`n✅ Push réussi!" -ForegroundColor Green
    Write-Host "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" -ForegroundColor Cyan
    Write-Host "`n🎉 Votre projet est sur GitHub !" -ForegroundColor Green
    Write-Host "`n📍 Accédez à: https://github.com/$username/$reponame" -ForegroundColor Cyan
    Write-Host "`n💡 Prochains commits:" -ForegroundColor Yellow
    Write-Host "   git add ."
    Write-Host "   git commit -m 'Your message'"
    Write-Host "   git push`n"
} else {
    Write-Host "`n❌ Erreur lors du push" -ForegroundColor Red
    Write-Host "`n💡 Vérifiez que:`n" -ForegroundColor Yellow
    Write-Host "1. Votre dépôt GitHub existe: https://github.com/$username/$reponame"
    Write-Host "2. Vous avez configuré l'authentification GitHub"
    Write-Host "3. Vous avez un token d'accès personnel ou SSH configuré`n"
    exit 1
}
