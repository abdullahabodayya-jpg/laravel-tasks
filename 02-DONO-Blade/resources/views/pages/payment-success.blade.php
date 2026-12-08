{-- DONO frontend-only Laravel Blade conversion: payment-success.html --}
@extends('layouts.app')

@section('title', 'Payment status | DONO')
@section('body_class', 'dono-payment-page')

@section('head')
<link rel="stylesheet" href="/assets/css/customer-shell.css"><link rel="stylesheet" href="/assets/css/payment-result.css">
<link rel="stylesheet" href="/assets/css/dono-customer-ux.css">
@endsection

@section('content')
<main class="dono-payment-card" aria-labelledby="payment-heading"><div class="symbol" aria-hidden="true">♡</div>
<h1 id="payment-heading">Checking your payment</h1><p id="payment-status" role="status" aria-live="polite" data-state="pending">We are verifying your order securely. This may take a moment.</p>
<p id="payment-order" hidden></p>
<div class="dono-payment-actions"><a href="my-orders.html">My orders</a><a href="products.html">Continue shopping</a></div></main>
@endsection
