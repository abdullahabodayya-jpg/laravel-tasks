# DONO frontend in Laravel

Prior DONO team project frontend, converted to Blade. Overlay already merged into Laravel. Frontend only, no real payment/auth/database.

    composer install
    Copy-Item .env.example .env
    php artisan key:generate
    php artisan serve

Open /, /products.html, /cart.html, /login.html, /admin/index.html. Database optional.
