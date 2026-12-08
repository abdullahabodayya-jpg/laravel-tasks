{-- DONO frontend-only Laravel Blade conversion: wishlist.html --}
@extends('layouts.app')

@section('title', 'My Wishlist | DONO')
@section('body_class', 'dono-customer-theme')

@section('head')
<link rel="stylesheet" href="/assets/css/wishlist.css?v=20261101-5">
<link rel="stylesheet" href="/assets/css/customer-shell.css">
<link rel="stylesheet" href="/assets/css/customer-theme.css">

<link rel="stylesheet" href="/assets/css/customer-product-reference.css"><link rel="stylesheet" href="/assets/css/dono-customer-ux.css">
<link rel="stylesheet" href="/assets/css/dono-brand-unified.css">
@endsection

@section('content')
<main class="wishlist-page">

        <header class="wishlist-header">
            <h1>My Wishlist</h1>
            <p>Your favorite gifts, all in one place.</p>
        </header>

        <section class="wishlist-section">

            <!-- Wishlist Count -->
            <h2 id="wishlist-count">Your Favorites (0)</h2>

            <!-- Wishlist Products -->
            <div class="wishlist-grid" id="wishlist-grid">
                <!-- Products will be loaded from the API -->
            </div>

            <!-- Empty Wishlist -->
            <div class="empty-wishlist" id="empty-wishlist" hidden>
                <h3>Your wishlist is empty!</h3>
                <p>Save your favorite gifts to see them here.</p>
            </div>

            <!-- Wishlist Messages -->
            <p id="wishlist-message" role="status" aria-live="polite"></p>

        </section>

    </main>
@endsection
