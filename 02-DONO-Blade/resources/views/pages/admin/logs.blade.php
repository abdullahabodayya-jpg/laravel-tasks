{-- DONO frontend-only Laravel Blade conversion: admin/logs.html --}
@extends('layouts.app')

@section('title', 'Activity log | DONO Admin')
@section('body_class', '')

@section('head')
<link rel="stylesheet" href="/assets/css/global.css"><link rel="stylesheet" href="/assets/css/pages/admin-layout.css"><link rel="stylesheet" href="/assets/css/admin-integrated-reference.css">
@endsection

@section('content')
<div class="admin-layout"><div class="admin-drawer-overlay" id="adminDrawerOverlay" aria-hidden="true"></div><aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation"></aside><main class="admin-main"><header class="admin-topbar" id="adminTopbar"></header><div class="admin-content" style="padding:clamp(18px,3vw,48px)"><section class="admin-integrated-header"><div><div class="admin-integrated-eyebrow">AUDIT TRAIL</div><h2>Activity log</h2><p>Most recent administrator operations captured by DONO.</p></div></section><section class="admin-integrated-panel"><p class="admin-integrated-note" id="logsMessage" role="status">Loading…</p><div class="admin-integrated-table-wrap"><table class="admin-integrated-table"><thead><tr><th>When</th><th>Admin ID</th><th>Action</th><th>Details</th></tr></thead><tbody id="logsTable"></tbody></table></div></section></div></main></div>
@endsection
