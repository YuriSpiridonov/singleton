## Task

Erstellen Sie eine Klasse nach dem Singelton-Entwurfsmuster in PHP, die eine
Datenbankverbindung zu einem DB-Server erstellt.

## Installation

```bash
composer require vlucas/phpdotenv

cp .env.example .env
nano .env  # Edit DB_HOST, DB_NAME, DB_USER, DB_PASS

# Setup database
mysql -u root -p < setup_database.sql
```

## Run

```bash
php test.php
```
