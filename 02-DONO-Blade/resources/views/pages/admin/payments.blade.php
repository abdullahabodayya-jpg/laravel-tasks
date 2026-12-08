{-- DONO frontend-only Laravel Blade conversion: admin/payments.html --}
@extends('layouts.app')

@section('title', 'Payments & refunds | DONO Admin')
@section('body_class', '')

@section('head')
<link rel="stylesheet" href="/assets/css/global.css"><link rel="stylesheet" href="/assets/css/pages/admin-layout.css"><link rel="stylesheet" href="/assets/css/admin-integrated-reference.css"><link rel="stylesheet" href="/assets/css/admin-overview-unified.css?v=20261101-admin">
@endsection

@section('content')
<div class="admin-layout"><div class="admin-drawer-overlay" id="adminDrawerOverlay" aria-hidden="true"></div><aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation"></aside><main class="admin-main"><header class="admin-topbar" id="adminTopbar"></header><div class="admin-content" style="padding:clamp(18px,3vw,48px)"><section class="admin-integrated-header"><div><div class="admin-integrated-eyebrow">STRIPE OPERATIONS</div><h2>Payments & refunds</h2><p>Review Stripe payments and initiate authorized refunds in test or production mode.</p></div></section><section class="admin-integrated-panel"><div class="admin-integrated-toolbar"><label>Find an order or payment<input type="search" id="paymentsSearch" placeholder="Order number or payment ID"></label><label>Status<select id="paymentsFilter"><option value="">All payments</option><option value="pending">Pending</option><option value="succeeded">Succeeded</option><option value="failed">Failed</option><option value="refunded">Refunded</option></select></label><button id="paymentsRefresh" class="admin-integrated-action" type="button">↻ Refresh</button></div><p id="paymentsMessage" class="admin-integrated-note" role="status"></p><div class="admin-integrated-table-wrap"><table class="admin-integrated-table"><thead><tr><th>Payment</th><th>Order</th><th>Amount</th><th>Provider</th><th>Status</th><th>Action</th></tr></thead><tbody id="paymentsTable"><tr><td colspan="6">Loading payments…</td></tr></tbody></table></div></section></div></main></div>
@endsection
