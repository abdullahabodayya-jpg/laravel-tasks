{-- DONO frontend-only Laravel Blade conversion: admin/users.html --}
@extends('layouts.app')

@section('title', 'People & community | DONO Admin')
@section('body_class', '')

@section('head')
<link rel="stylesheet" href="/assets/css/global.css"><link rel="stylesheet" href="/assets/css/pages/admin-layout.css"><link rel="stylesheet" href="/assets/css/admin-integrated-reference.css"><link rel="stylesheet" href="/assets/css/admin-overview-unified.css?v=20261101-admin">
@endsection

@section('content')
<div class="admin-layout"><div class="admin-drawer-overlay" id="adminDrawerOverlay" aria-hidden="true"></div><aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation"></aside><main class="admin-main"><header class="admin-topbar" id="adminTopbar"></header><div class="admin-content" style="padding:clamp(18px,3vw,48px)"><section class="admin-integrated-header"><div><div class="admin-integrated-eyebrow">DONO PEOPLE</div><h2>People & community</h2><p>View registered customers and their confirmed order history.</p></div></section><section class="admin-integrated-panel"><div class="admin-integrated-toolbar"><label>Search users<input type="search" id="searchInput" placeholder="Name, email or phone"></label><label>Gender<select id="genderFilter"><option value="">All</option><option value="male">Male</option><option value="female">Female</option></select></label><label>Sort<select id="sortFilter"><option value="newest">Newest</option><option value="oldest">Oldest</option></select></label></div><p class="admin-integrated-note" id="usersMessage" role="status"></p><div class="admin-integrated-table-wrap"><table class="admin-integrated-table"><thead><tr><th>Customer</th><th>Phone</th><th>Gender</th><th>Orders</th><th>Spent</th><th>Joined</th></tr></thead><tbody id="usersTableBody"><tr><td colspan="6">Loading users…</td></tr></tbody></table></div></section></div></main></div>
@endsection
