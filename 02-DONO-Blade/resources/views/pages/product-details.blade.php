{-- DONO frontend-only Laravel Blade conversion: product-details.html --}
@extends('layouts.app')

@section('title', 'DONO | Product Details')
@section('body_class', 'dono-customer-theme')

@section('head')
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>

<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&amp;family=Playfair+Display:wght@600;700&amp;display=swap" rel="stylesheet"/>
<link href="/assets/css/product-details.css" rel="stylesheet"/>
<link href="/assets/css/pages/product-reviews.css" rel="stylesheet"/>
<link href="/assets/css/customer-shell.css" rel="stylesheet"/>
<link href="/assets/css/customer-theme.css" rel="stylesheet"/>

<link rel="stylesheet" href="/assets/css/customer-product-reference.css"><link rel="stylesheet" href="/assets/css/dono-customer-ux.css?v=20261101-5">
<link rel="stylesheet" href="/assets/css/dono-brand-unified.css?v=20261101-5">
@endsection

@section('content')
<main class="page-container">
<div class="breadcrumb">
<a href="products.html">Home</a>
<span>/</span>
<a href="products.html">Shop</a>
<span>/</span>
<span>Product Details</span>
</div>
<section id="product-content">
<div class="loading-message">Loading product...</div>
</section>
<section id="product-reviews" class="dono-product-reviews" aria-label="Customer reviews"></section>
</main>
<footer class="site-footer">
<div class="footer-container">
<div>
<a class="logo footer-logo" href="products.html">dono<span>.</span></a>
<p>Make every moment feel special.</p>
</div>
<p>© 2026 DONO. All rights reserved.</p>
</div>
</footer>
<div class="toast" id="toast"></div>
@endsection
