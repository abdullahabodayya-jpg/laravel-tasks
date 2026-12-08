{-- DONO frontend-only Laravel Blade conversion: my-orders.html --}
@extends('layouts.app')

@section('title', 'My Orders | DONO')
@section('body_class', 'dono-customer-theme')

@section('head')
<link rel="stylesheet" href="/assets/css/my-orders.css">
<link rel="stylesheet" href="/assets/css/customer-shell.css">
<link rel="stylesheet" href="/assets/css/customer-theme.css">

<link rel="stylesheet" href="/assets/css/customer-product-reference.css"><link rel="stylesheet" href="/assets/css/dono-customer-ux.css">
<link rel="stylesheet" href="/assets/css/dono-brand-unified.css">
@endsection

@section('content')
<main class="orders-page">

        <header class="orders-header">
            <h1>My Orders</h1>
            <p>View and track all your gift orders in one place.</p>
        </header>

        <section class="orders-section">

            <h2 id="orders-count">Your Orders (0)</h2>

            <!-- Orders inserted by JavaScript -->
            <div id="orders-list"></div>

            <!-- Empty State -->
            <div class="empty-orders" id="empty-orders" hidden>
                <h3>No orders yet!</h3>
                <p>Your orders will appear here after checkout.</p>
            </div>

        </section>

    </main>
@endsection
