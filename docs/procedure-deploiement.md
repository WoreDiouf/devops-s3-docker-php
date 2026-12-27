# Procédure de déploiement et d'exploitation

## 1. Lancement initial (v1.0.0)
```powershell
Copy-Item .env.example .env
docker build -t mon-app-php:1.0.0 .
\$env:APP_VERSION="1.0.0"
docker compose up -d
```

## 2. Diagnostic et vérification de santé
```powershell
docker compose ps
docker compose logs --tail 30 web
Invoke-RestMethod http://localhost:8080/health.php
Invoke-RestMethod http://localhost:8080/info.php
```

## 3. Mise à jour vers la version 1.1.0
```powershell
docker build -t mon-app-php:1.1.0 .
\$env:APP_VERSION="1.1.0"
docker compose up -d
```

## 4. Rollback vers la version 1.0.0
```powershell
\$env:APP_VERSION="1.0.0"
docker compose up -d
docker compose ps
```

## 5. Nettoyage
```powershell
docker compose down
docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
docker image prune -f
```
