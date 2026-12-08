{-- DONO frontend-only Laravel Blade conversion: admin/categories.html --}
@extends('layouts.app')

@section('title', 'Categories & collections | DONO Admin')
@section('body_class', '')

@section('head')
<link rel="stylesheet" href="/assets/css/global.css"><link rel="stylesheet" href="/assets/css/pages/admin-layout.css"><link rel="stylesheet" href="/assets/css/admin-integrated-reference.css"><link rel="stylesheet" href="/assets/css/admin-overview-unified.css?v=20261101-admin">
@endsection

@section('content')
<div class="admin-layout"><div class="admin-drawer-overlay" id="adminDrawerOverlay" aria-hidden="true"></div><aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation"></aside><main class="admin-main"><header class="admin-topbar" id="adminTopbar"></header><div class="admin-content" style="padding:clamp(18px,3vw,48px)"><section class="admin-integrated-header"><div><div class="admin-integrated-eyebrow">GIFT ORGANIZATION</div><h2>Categories & collections</h2><p>Organize gifts without changing existing product records.</p></div></section><section class="admin-integrated-panel"><div class="admin-integrated-toolbar"><label>Search categories<input id="categorySearch" type="search" placeholder="Find a category"></label><button id="categoryAdd" class="admin-integrated-action" type="button">＋ Add category</button></div><form id="categoryForm" class="admin-integrated-form" hidden><input type="hidden" id="categoryId"><label>Category name <input type="text" id="categoryName" maxlength="100" required></label><label>Image URL (optional) <input id="categoryImage" maxlength="255"></label><label>Description <textarea id="categoryDescription" rows="2"></textarea></label><div class="admin-form-actions"><button type="submit">Save category</button><button type="button" id="categoryCancel">Cancel</button></div></form><p id="categoryMessage" class="admin-integrated-note" role="status"></p><div class="admin-integrated-table-wrap"><table class="admin-integrated-table"><thead><tr><th>Category</th><th>Description</th><th>Products</th><th>Actions</th></tr></thead><tbody id="categoryTable"><tr><td colspan="4">Loading categories…</td></tr></tbody></table></div></section></div></main></div>
@endsection
