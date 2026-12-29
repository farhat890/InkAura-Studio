<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Control Center') | InkAura Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --adm-bg: #060908;
            --adm-white: rgba(10, 19, 16, 0.90);
            --adm-ink: #F8F4EA;
            --adm-muted: #CFC7B7;
            --adm-gold: #F4CE6A;
            --adm-accent: #0D5E46;
            --adm-border: rgba(229, 185, 92, 0.34);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background:
                radial-gradient(circle at 12% 18%, rgba(13, 94, 70, 0.30), transparent 44%),
                radial-gradient(circle at 86% 78%, rgba(217, 155, 38, 0.20), transparent 44%),
                #060908;
            color: var(--adm-ink);
            font-family: 'Inter', sans-serif;
        }
        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #F8F4EA;
            --bs-table-border-color: rgba(229, 185, 92, 0.22);
        }
        .form-control, .form-select {
            background: rgba(6, 12, 10, 0.92) !important;
            border: 1px solid rgba(229, 185, 92, 0.40) !important;
            color: #F8F4EA !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #F6CF6B !important;
            box-shadow: 0 0 0 3px rgba(229, 185, 92, 0.20) !important;
        }
        .text-muted { color: #B8B0A0 !important; }
        .adm-shell {
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
            min-height: 100vh;
        }
        .adm-sidebar {
            background: var(--adm-white);
            border-right: 1px solid var(--adm-border);
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .adm-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 10px 18px;
            border-bottom: 1px solid var(--adm-border);
            margin-bottom: 10px;
            text-decoration: none;
            color: var(--adm-ink);
        }
        .adm-brand img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 2px solid var(--adm-gold);
            object-fit: cover;
        }
        .adm-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(229, 185, 92, 0.16);
            border: 1px solid rgba(229, 185, 92, 0.48);
            color: #F6CF6B;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .adm-nav-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #E5B95C;
            padding: 12px 12px 4px;
        }
        .adm-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #E2DACB;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s ease;
        }
        .adm-link:hover {
            background: rgba(13, 94, 70, 0.35);
            color: #FFFFFF;
        }
        .adm-link.active {
            background: linear-gradient(135deg, #0D5E46 0%, #B88322 52%, #F6CF6B 100%);
            color: #FFFFFF;
            box-shadow: 0 8px 22px rgba(217, 155, 38, 0.30);
        }
        .adm-main {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .adm-topbar {
            background: var(--adm-white);
            border-bottom: 1px solid var(--adm-border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .adm-content {
            padding: 28px;
            flex: 1;
        }
        .adm-card {
            background: var(--adm-white);
            backdrop-filter: blur(16px);
            border: 1px solid var(--adm-border);
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 18px 46px rgba(0, 0, 0, 0.46);
            color: #F8F4EA;
        }
        .btn-adm-primary {
            background: linear-gradient(135deg, #0D5E46 0%, #B88322 52%, #F6CF6B 100%);
            color: #FFFFFF !important;
            border: 1px solid rgba(255, 232, 168, 0.68);
            border-radius: 999px;
            padding: 9px 18px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 24px rgba(217, 155, 38, 0.30);
        }
        .btn-adm-primary:hover {
            background: linear-gradient(135deg, #F8D46B 0%, #DF9B26 52%, #0F6B4E 100%);
            border-color: #FFFFFF;
            transform: translateY(-1px);
        }
        @media (max-width: 991px) {
            .adm-shell { grid-template-columns: 1fr; }
            .adm-sidebar { position: static; height: auto; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="adm-shell">
    <aside class="adm-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="adm-brand">
            <img src="{{ asset('images/logo.jpeg') }}" alt="InkAura Admin">
            <div>
                <div style="font-family:'Cormorant Garamond',serif;font-weight:700;font-size:20px;line-height:1.1;">InkAura</div>
                <span class="adm-badge">Admin Portal</span>
            </div>
        </a>

        <div class="adm-nav-label">Platform Control</div>
        <a href="{{ route('admin.dashboard') }}" class="adm-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> Dashboard Overview
        </a>
        <a href="{{ route('admin.users') }}" class="adm-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="fa-solid fa-users-cog"></i> Users &amp; Roles
        </a>

        <div class="adm-nav-label">Marketplace Moderation</div>
        <a href="{{ route('admin.artists') }}" class="adm-link {{ request()->routeIs('admin.artists*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-check"></i> Approve Artists
        </a>
        <a href="{{ route('admin.artworks') }}" class="adm-link {{ request()->routeIs('admin.artworks') ? 'active' : '' }}">
            <i class="fa-solid fa-palette"></i> Moderate Artworks
        </a>
        <a href="{{ route('admin.artworks.create') }}" class="adm-link {{ request()->routeIs('admin.artworks.create') ? 'active' : '' }}">
            <i class="fa-solid fa-plus-circle"></i> Add Artwork
        </a>
        <a href="{{ route('admin.categories') }}" class="adm-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group"></i> Categories
        </a>

        <div class="adm-nav-label">Orders &amp; Commissions</div>
        <a href="{{ route('admin.orders') }}" class="adm-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <i class="fa-solid fa-bag-shopping"></i> All Orders
        </a>
        <a href="{{ route('admin.custom-orders') }}" class="adm-link {{ request()->routeIs('admin.custom-orders*') ? 'active' : '' }}">
            <i class="fa-solid fa-wand-magic-sparkles"></i> AI Aura Requests
        </a>

        <div class="adm-nav-label mt-auto">Navigation</div>
        <a href="{{ route('home') }}" class="adm-link">
            <i class="fa-solid fa-store"></i> Visit Storefront
        </a>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="adm-link w-100 border-0 bg-transparent text-danger">
                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
            </button>
        </form>
    </aside>

    <div class="adm-main">
        <header class="adm-topbar">
            <div>
                <span style="font-size:12px;color:#CFC7B7;">InkAura Studio · Independent Platform Administration</span>
                <h2 style="font-family:'Cormorant Garamond',serif;font-weight:700;font-size:26px;margin:0;color:#FFFFFF;">@yield('page_title', 'Admin Control Center')</h2>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="adm-badge"><i class="fa-solid fa-shield-halved me-1"></i> Role: ADMIN</span>
                <span style="font-size:13px;font-weight:600;color:#F6CF6B;">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <main class="adm-content">
            @if(session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger mb-4">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
