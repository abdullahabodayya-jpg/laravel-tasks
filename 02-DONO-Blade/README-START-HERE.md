# DONO Laravel Frontend Assignment — Ready-to-Copy Overlay

## What this archive is
- **NOT** a full Laravel installation. It is the converted frontend that you copy **on top of a new Laravel 12 application**.
- Source: uploaded DONO-v2-Auth-Explore-Profile-Review.zip. **Only frontend** files were used.
- Blade Layout: `resources/views/layouts/app.blade.php` — `@yield('title')`, `@yield('head')`, `@yield('content')`, `@yield('scripts')`.
- Blade pages: `resources/views/pages/*.blade.php`, `resources/views/pages/admin/*.blade.php` — `@extends` + `@section`.
- Route calls controller: `routes/web.php` → `DonoPageController@show` → Blade view.
- Static CSS, images and original JS assets: `public/assets/`.
- Demo JavaScript: `public/assets/js/dono-demo.js` (catalog, local cart/wishlist, filter; no backend).

## Windows + XAMPP instructions (PowerShell)

1. Open PowerShell in `C:\xampp\htdocs`.
2. Create your new Laravel application (Composer must be installed):

   ```powershell
   composer create-project laravel/laravel dono-laravel "^12.0"
   cd dono-laravel
   ```

3. Unzip this archive. **Copy the contents of `DONO-Laravel-Frontend-Overlay`** into `C:\xampp\htdocs\dono-laravel\` (merge directories; overwrite `routes/web.php`).
   Do NOT put the overlay folder itself inside Laravel's root.
4. Start the app:

   ```powershell
   php artisan optimize:clear
   php artisan route:list
   php artisan serve
   ```

5. Open:
   - `http://127.0.0.1:8000/` (landing)
   - `http://127.0.0.1:8000/products.html` (demo catalog)
   - `http://127.0.0.1:8000/login.html` (login UI only)
   - `http://127.0.0.1:8000/cart.html` (local demo cart)
   - `http://127.0.0.1:8000/admin/index.html` (admin UI preview)

### Important
- **Frontend-only**: auth / registration / checkout / admin CRUD / payments / API-powered pages do not connect to a backend. Product data in `/assets/js/dono-demo.js` is mock data, and cart/wishlist are browser-local demos.
- CSS, images, most existing HTML retained. Original API-dependent JavaScript is copied but intentionally not loaded.
- The original `landing.js` is still loaded to preserve landing image slots/animations.
- Images and URLs from the old site point to `/assets/...` in the new Laravel `public` folder.
- All user-facing HTML pages with a complete `<html>` document were converted, including the admin area. Legacy redirect and callback files map to frontend pages.
- No Model, Migration, SQL, database, custom API, payment system, or old PHP backend is required for this assignment.
- `@yield` is in the layout; each page declares its `@section` and inherits with `@extends('layouts.app')`.
- To verify, open DevTools > Network and confirm CSS/images return 200, and run `php artisan route:list`.
- This archive was generated and syntax-checked but Laravel itself could NOT be run in the build environment because the Laravel framework/Composer dependencies are unavailable here. Run commands on your local machine to confirm.

## Example Blade

`resources/views/layouts/app.blade.php`:
```blade
<title>@yield('title', 'DONO')</title>
@yield('head')
<body class="@yield('body_class')">
  @yield('content')
  @yield('scripts')
</body>
```

`resources/views/pages/products.blade.php`:
```blade
@extends('layouts.app')
@section('title', 'Explore gifts | DONO')
@section('head')
  <link rel="stylesheet" href="/assets/css/pages/products.css">
@endsection
@section('content')
  <main>...</main>
@endsection
```

## Known limitations
- This is a **visual/frontend conversion**, not a full functioning store. Interfaces that previously fetched the PHP API may contain empty dynamic tables or demo placeholders. Those should not be presented as real data.
- Some original links may point to advanced legacy backend operations and do not perform them.
- Backend-dependent forms are prevented from performing real submissions in the provided demo code when selected.
- Original JavaScript files are retained for reference; use only scripts included by the Blade layout unless you also implement the missing APIs.
