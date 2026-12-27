# TP DevOps — Conteneurisation PHP/Apache avec Docker

## Présentation du projet
Mini-application web PHP/Apache conteneurisée avec Docker et orchestrée via Docker Compose. Elle expose trois routes :
- `/` : page d'accueil affichant la version applicative (`APP_VERSION`), le nom d'hôte du conteneur, la date du serveur et la version de PHP.
- `/info.php` : endpoint JSON exposant des métadonnées non sensibles sur l'application et le serveur.
- `/health.php` : endpoint JSON de vérification de santé (`{"status": "ok"}`) utilisé par le `HEALTHCHECK` Docker.

## Prérequis
- Windows 10/11 64 bits avec virtualisation matérielle activée
- WSL 2 à jour
- Docker Desktop (moteur Linux activé)

## Démarrage rapide
1. Copier le fichier d'environnement : `Copy-Item .env.example .env`
2. Démarrer le service : `docker compose up -d --build`
3. Tester sur `http://localhost:8080`, `http://localhost:8080/info.php` et `http://localhost:8080/health.php`.

## Registre public
Images publiées sur Docker Hub : `woreshu/mon-app-php` (tags `1.0.0` et `1.1.0`).
