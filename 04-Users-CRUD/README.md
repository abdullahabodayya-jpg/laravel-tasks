# 04-Users-CRUD

Install PHP 8.2+, Composer, and MySQL. In PowerShell: 

    composer install
    Copy-Item .env.example .env
    php artisan key:generate

Create the empty database named in .env using phpMyAdmin, then run:

    php artisan migrate --seed
    php artisan serve

Open http://127.0.0.1:8000. Use a fresh database, not existing project data.
