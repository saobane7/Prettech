# PrêtTech

Application web de gestion du prêt de matériel (Symfony 8 · PHP 8.5 · MariaDB).

## Prérequis

- PHP 8.4 minimum avec l'extension `pdo_mysql` activée
- Composer
- Symfony CLI (https://symfony.com/download)
- MariaDB 10.11 (via XAMPP)
- Git

## Installation

```bash
git clone https://github.com/saobane7/Prettech.git
cd Prettech
composer install
```

## Configuration

1. Copier `.env` vers `.env.local` :
   ```bash
   cp .env .env.local
   ```
2. Dans `.env.local`, renseigner la base :
   ```dotenv
   DATABASE_URL="mysql://root:@127.0.0.1:3306/prettech?serverVersion=10.11.19-MariaDB&charset=utf8mb4"
   ```
3. Créer la base :
   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS prettech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
4. Appliquer les migrations :
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

## Lancer le serveur

```bash
symfony server:start
```

Pages disponibles :

- `/` — accueil
- `/materiels` — liste des matériels

## Vérifier les routes

```bash
php bin/console debug:router
```