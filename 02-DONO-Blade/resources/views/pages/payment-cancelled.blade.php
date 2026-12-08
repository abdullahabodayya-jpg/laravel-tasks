{-- DONO frontend-only Laravel Blade conversion: payment-cancelled.html --}
@extends('layouts.app')

@section('title', 'Checkout cancelled | DONO')
@section('body_class', 'dono-payment-page')

@section('head')
<link rel="stylesheet" href="/assets/css/customer-shell.css"><link rel="stylesheet" href="/assets/css/payment-result.css"><link rel="stylesheet" href="/assets/css/dono-customer-ux.css">
@endsection

@section('content')
<main class="dono-payment-card"><div class="symbol" aria-hidden="true">↶</div><h1>Checkout cancelled</h1>
<p>No successful payment was confirmed by this checkout. Your gift bag is still available if you want to try again.</p>
<div class="dono-payment-actions"><a href="cart.html">Back to gift bag</a><a href="products.html">Explore gifts</a></div></main>
@endsection
