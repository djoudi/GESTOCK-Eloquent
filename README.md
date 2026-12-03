# GESTOCK — Eloquent Relationships Master Lab | DGPC
Laravel 13 / PHP compatible / SQLite ou PostgreSQL 18. Local uniquement, sans authentification, sans Node. Composer et accès Internet nécessaires.
## Installation
Ubuntu: `bash install.sh` ; Windows: `./install.ps1`. Puis `cd gestock-relations` et `php artisan serve`. Ouvrir http://127.0.0.1:8000. Le squelette Laravel utilise SQLite par défaut.
## PostgreSQL
Depuis le dossier du kit: `docker compose up -d`. Dans le .env du projet installé remplacer DB_CONNECTION par pgsql, DB_HOST=127.0.0.1, DB_PORT=5433, DB_DATABASE=gestock_relations, DB_USERNAME=gestock, DB_PASSWORD=local_lab_only. Puis `php artisan config:clear` et `php artisan migrate --seed` sur la base vide. Les tests utilisent la configuration de test du squelette (SQLite), pas la base de cours.
## Séance
H1 clés et SQL; H2 migrations; H3 1:1 et 1:N; H4 pivot; H5 polymorphisme et N+1; H6 exercices.
## Limites
Données fictives; pas de gestion réelle des mouvements ni de fichiers. Ne pas exposer le serveur. Seeder prévu pour une base vide. Les relations polymorphes ne disposent pas de FK vers plusieurs tables. Les quantités sont des données de démonstration.

