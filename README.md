# Taxi-Moto

Gestion d'une location de motos-taxis : courses, conducteurs, motos, validation et bilan financier, avec des paramètres modifiables. PHP, Flight, MySQL.

## Arborescence

```
app/config/        configuration, services, routes
app/controllers/   logique des courses
app/models/        modèles
views/             pages
public/            point d'entrée (index.php), styles, images
database/          database.sql
docs/              répartition des tâches
```

## Installation

Prérequis : PHP 8, Composer, MySQL ou MariaDB.

1. Importer `database/database.sql` (il crée la base `TaxiMoto`).
2. Vérifier les accès à la base dans `app/config/config.php`.
3. Installer et lancer :

```bash
composer install
php -S localhost:8000 -t public
```

Avec XAMPP, placer le projet dans `htdocs/` et ouvrir son dossier `public/`.

## Utilisation

| Adresse | Rôle |
|---|---|
| `/` ou `/course/nouvelle` | saisir une course |
| `/course/validation` | valider ou refuser les courses |
| `/course/ajouter-conducteur`, `/course/ajouter-moto` | ajouter un conducteur, une moto |
| `/course/bilan`, `/course/bilan-conducteur` | bilan général, bilan par conducteur |
| `/course/parametres` | prix de l'essence, pourcentages, consommation |
