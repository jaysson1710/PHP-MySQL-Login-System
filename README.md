# PHP-MySQL-Login-System
User login and registration system built with PHP and MySQL.

**Live Project URL -** [PHP-MySQL-Login-System](https://live-demo97.000webhostapp.com/)

## Requirements

- PHP 8.1 or newer with the `mysqli` extension
- MySQL or MariaDB
- Composer 2

## Local setup

1. Create the database and import the provided schema:

   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS registered CHARACTER SET utf8mb4;"
   mysql -u root -p registered < registered.sql
   ```

2. Update `config.php` if the local database host, username, password, or database name differs from its defaults:

   ```php
   define("DB_SERVER", "localhost");
   define("DB_USERNAME", "root");
   define("DB_PASSWORD", "");
   define("DB_NAME", "registered");
   ```

3. Install the development dependencies:

   ```bash
   composer install
   ```

4. Start PHP's built-in server from the repository root:

   ```bash
   php -S localhost:8000
   ```

5. Open `http://localhost:8000/register.php` to create an account, then use `http://localhost:8000/login.php` to sign in.

## Development checks

The repository includes PHPUnit, Psalm, and PHP_CodeSniffer configuration.

```bash
composer test
composer psalm
composer phpcs
```

CI uses PHP 8.2 and runs the same PHPUnit, Psalm, and PHPCS tools. The database setup and application server commands above are required for running the application locally; the unit tests do not require MySQL.

## Screenshots

![screenshot](./img/screenshot-1.png)
![screenshot](./img/screenshot-2.png)
![screenshot](./img/screenshot-3.png)
![screenshot](./img/screenshot-4.png)
![screenshot](./img/screenshot-5.png)
![screenshot](./img/screenshot-6.png)
