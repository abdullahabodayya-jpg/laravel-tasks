<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonoPageController;

// Frontend-only DONO demo. Explicit list: no database, authentication or API.
$pages = [
    '/' => 'pages.landing',
    '/admin-orders.html' => 'pages.my-orders',
    '/admin/categories.html' => 'pages.admin.categories',
    '/admin/coupons.html' => 'pages.admin.coupons',
    '/admin/custom-box-catalog.html' => 'pages.admin.custom-box-catalog',
    '/admin/index.html' => 'pages.admin.index',
    '/admin/logs.html' => 'pages.admin.logs',
    '/admin/orders.html' => 'pages.admin.orders',
    '/admin/payments.html' => 'pages.admin.payments',
    '/admin/products.html' => 'pages.admin.products',
    '/admin/reviews.html' => 'pages.admin.reviews',
    '/admin/users.html' => 'pages.admin.users',
    '/cart.html' => 'pages.cart',
    '/complete-profile.html' => 'pages.complete-profile',
    '/custom-box.html' => 'pages.custom-box',
    '/google-callback.html' => 'pages.login',
    '/index.html' => 'pages.landing',
    '/landing.html' => 'pages.landing',
    '/login.html' => 'pages.login',
    '/my-orders.html' => 'pages.my-orders',
    '/payment-cancelled.html' => 'pages.payment-cancelled',
    '/payment-success.html' => 'pages.payment-success',
    '/product-details.html' => 'pages.product-details',
    '/products.html' => 'pages.products',
    '/profile.html' => 'pages.profile',
    '/register.html' => 'pages.register',
    '/reviews-preview.html' => 'pages.reviews-preview',
    '/wishlist.html' => 'pages.wishlist',
 ];

foreach ($pages as $url => $viewName) {
    Route::get($url, [DonoPageController::class, 'show'])
        ->defaults('viewName', $viewName);
}

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
