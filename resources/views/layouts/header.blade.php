<nav class="ia-navbar ia-navbar-home navbar navbar-expand-xl fixed-top">
    <div class="container-fluid px-3 px-lg-5">

        {{-- BRAND --}}
        <a class="navbar-brand ia-brand" href="{{ route('home') }}">
            <span class="ia-brand-mark">
                <img src="{{ asset('images/logo.jpeg') }}" alt="InkAura Studio emblem">
            </span>
            <span class="ia-brand-copy">
                <span class="ia-brand-name">InkAura</span>
                <span class="ia-brand-studio">S T U D I O</span>
            </span>
        </a>

        {{-- MOBILE MENU BUTTON --}}
        <button class="navbar-toggler ia-menu-toggle" type="button" data-bs-toggle="collapse"
            data-bs-target="#iaNavbarContent" aria-controls="iaNavbarContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>

        {{-- NAVIGATION --}}
        <div class="collapse navbar-collapse" id="iaNavbarContent">
            <ul class="navbar-nav mx-auto ia-nav-links">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fa-solid fa-house me-1" style="font-size:11px;"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Collection</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('artists.*') ? 'active' : '' }}" href="{{ route('artists.index') }}">Artists</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ai.*') ? 'active' : '' }}" href="{{ route('ai.studio') }}">
                        <i class="fa-solid fa-sparkles me-1" style="font-size:11px;color:#E5B95C;"></i> AI Studio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ar.*') ? 'active' : '' }}" href="{{ route('ar.preview') }}">
                        <i class="fa-solid fa-cube me-1" style="font-size:11px;color:#E5B95C;"></i> AR Preview
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pages.about') ? 'active' : '' }}" href="{{ route('pages.about') }}">Our Story</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pages.contact') ? 'active' : '' }}" href="{{ route('pages.contact') }}">Contact</a>
                </li>
            </ul>

            {{-- ACTIONS --}}
            <div class="ia-nav-actions">
                <a class="ia-nav-icon" href="{{ route('shop.index') }}" aria-label="Search collection" title="Collection">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </a>
                <a class="ia-nav-icon" href="{{ route('wishlist.index') }}" aria-label="Wishlist" title="Wishlist">
                    <i class="fa-regular fa-heart"></i>
                </a>
                <a class="ia-nav-icon" href="{{ route('cart.index') }}" aria-label="Shopping bag" title="Shopping bag">
                    <i class="fa-solid fa-bag-shopping"></i>
                </a>

                {{-- ADMIN BUTTON ONLY VISIBLE WHEN LOGGED IN AS ADMIN (HIDDEN FROM PUBLIC VISITORS) --}}
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="ia-admin-nav-btn {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                       title="Separate Admin Control Center">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Admin</span>
                    </a>
                @endif

                @auth
                    @if(in_array(auth()->user()->role, ['owner_artist', 'admin'], true) || strtolower((string) auth()->user()->email) === 'farhatshabir86@gmail.com')
                        <a href="{{ route('owner.dashboard') }}" class="ia-register-button">
                            <i class="fa-solid fa-crown"></i> Owner Studio
                        </a>
                    @endif
                    <div class="dropdown">
                        <button class="ia-account-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}"
                                     style="width:28px;height:28px;object-fit:cover;border-radius:50%;border:1px solid rgba(166,132,62,.5);">
                            @else
                                <span style="width:28px;height:28px;display:grid;place-items:center;border-radius:50%;border:1px solid rgba(166,132,62,.45);background:#FAF8F4;color:#7D6025;font-family:'Cormorant Garamond',serif;font-size:15px;font-weight:700;">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </span>
                            @endif
                            <span>{{ auth()->user()->username ?: (auth()->user()->name ?? 'Account') }}</span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end ia-account-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fa-regular fa-user me-2"></i> Profile Settings</a></li>
                            @if(auth()->user()->role === 'admin')
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-shield-halved me-2"></i> Admin Panel</a></li>
                            @endif
                            @if(in_array(auth()->user()->role, ['owner_artist', 'admin'], true) || strtolower((string) auth()->user()->email) === 'farhatshabir86@gmail.com')
                                <li><a class="dropdown-item" href="{{ route('owner.dashboard') }}"><i class="fa-solid fa-crown me-2"></i> My Calligraphy Studio</a></li>
                            @endif
                            @if(in_array(auth()->user()->role, ['artist', 'owner_artist', 'admin'], true))
                                <li><a class="dropdown-item" href="{{ route('artist.dashboard') }}"><i class="fa-solid fa-palette me-2"></i> Artist Dashboard</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('orders.history') }}"><i class="fa-solid fa-box me-2"></i> My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="ia-login-link" href="{{ route('login') }}">Sign In</a>
                    <a class="ia-register-button" href="{{ route('register') }}">Create Account</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
    .ia-navbar {
        z-index: 1030;
        padding: 12px 0;
        background: rgba(255, 255, 255, 0.94);
        border-bottom: 1px solid rgba(20, 20, 22, 0.08);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }
    .ia-brand { display: inline-flex; align-items: center; gap: 11px; margin-right: 24px; padding: 0; }
    .ia-brand-mark {
        width: 44px; height: 44px; flex-shrink: 0; overflow: hidden;
        border: 1px solid rgba(166, 132, 62, 0.45); border-radius: 50%; background: #FAF8F4;
    }
    .ia-brand-mark img { width: 100%; height: 100%; display: block; object-fit: cover; }
    .ia-brand-copy { display: flex; flex-direction: column; line-height: 1; }
    .ia-brand-name { color: #141416; font-family: 'Cormorant Garamond', serif; font-size: 25px; font-weight: 600; letter-spacing: .3px; }
    .ia-brand-studio { margin-top: 3px; color: #7D6025; font-size: 8.5px; font-weight: 600; letter-spacing: 3.8px; }
    .ia-nav-links { gap: 6px; align-items: center; }
    .ia-navbar .ia-nav-links .nav-link {
        position: relative; padding: 10px 11px; color: #4A4A52 !important;
        font-size: 12px; font-weight: 500; letter-spacing: 0.04em; white-space: nowrap; transition: color .25s ease;
    }
    .ia-navbar .ia-nav-links .nav-link::after {
        position: absolute; right: 11px; bottom: 4px; left: 11px; height: 1.5px;
        background: #A6843E; content: ""; transform: scaleX(0); transition: transform .3s ease;
    }
    .ia-navbar .ia-nav-links .nav-link:hover,
    .ia-navbar .ia-nav-links .nav-link.active { color: #141416 !important; font-weight: 600; }
    .ia-navbar .ia-nav-links .nav-link:hover::after,
    .ia-navbar .ia-nav-links .nav-link.active::after { transform: scaleX(1); }
    .ia-nav-actions { display: flex; align-items: center; justify-content: center; gap: 10px; }
    .ia-nav-icon {
        width: 34px; height: 34px; display: grid; place-items: center; border-radius: 50%;
        color: #3F3F46; font-size: 14px; text-decoration: none; transition: color .2s ease, background .2s ease;
    }
    .ia-nav-icon:hover { color: #7D6025; background: #FAF8F4; }
    .ia-login-link { color: #141416; font-size: 12px; font-weight: 600; padding: 6px 10px; white-space: nowrap; }
    .ia-login-link:hover { color: #A6843E; }
    .ia-register-button {
        display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px;
        border-radius: 3px; background: #141416; border: 1px solid #141416;
        color: #FFFFFF; font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;
        text-decoration: none; white-space: nowrap; transition: all .25s ease;
    }
    .ia-register-button:hover { background: #A6843E; border-color: #A6843E; color: #FFFFFF; }
    .ia-admin-nav-btn {
        display: inline-flex; align-items: center; gap: 6px; padding: 8px 13px;
        border-radius: 3px; border: 1px solid rgba(30, 41, 59, 0.25); background: #F8FAFC;
        color: #1E293B; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;
        text-decoration: none; white-space: nowrap; transition: all .2s ease;
    }
    .ia-admin-nav-btn:hover, .ia-admin-nav-btn.active {
        background: #1E293B; border-color: #1E293B; color: #FFFFFF;
    }
    .ia-account-button {
        display: flex; align-items: center; gap: 8px; padding: 5px 12px; border-radius: 999px;
        border: 1px solid rgba(20, 20, 22, 0.12); background: #FAF8F4; color: #141416; font-size: 12px; font-weight: 600;
    }
    .ia-account-menu {
        min-width: 225px; margin-top: 10px !important; padding: 8px;
        border: 1px solid rgba(20, 20, 22, 0.1); border-radius: 8px;
        background: #FFFFFF; box-shadow: 0 20px 45px rgba(20, 20, 22, 0.12);
    }
    .ia-account-menu .dropdown-item { padding: 9px 12px; border-radius: 4px; color: #27272A; font-size: 13px; }
    .ia-account-menu .dropdown-item:hover { background: #FAF8F4; color: #7D6025; }
    .ia-menu-toggle { padding: 7px; border: 1px solid rgba(20, 20, 22, 0.2); border-radius: 4px; box-shadow: none !important; }
    .ia-menu-toggle span { width: 20px; height: 1.5px; display: block; margin: 5px 0; background: #141416; }

    /* OBSIDIAN & GOLD HOMEPAGE HEADER THEME */
    .ia-navbar.ia-navbar-home {
        background: rgba(10, 11, 15, 0.80);
        border-bottom: 1px solid rgba(229, 185, 92, 0.18);
    }
    .ia-navbar-home .ia-brand-name { color: #F7F1E3; }
    .ia-navbar-home .ia-brand-studio { color: #D4AF5F; }
    .ia-navbar-home .ia-nav-links {
        background: rgba(22, 20, 18, 0.78);
        border: 1px solid rgba(229, 185, 92, 0.28);
        border-radius: 999px;
        padding: 4px 7px;
        gap: 4px;
    }
    .ia-navbar-home .ia-nav-links .nav-link { color: #E2DACB !important; padding: 7px 14px; border-radius: 999px; }
    .ia-navbar-home .ia-nav-links .nav-link::after { display: none; }
    .ia-navbar-home .ia-nav-links .nav-link:hover { color: #FFFFFF !important; background: rgba(229, 185, 92, 0.16); }
    .ia-navbar-home .ia-nav-links .nav-link.active {
        background: linear-gradient(135deg, #F8E2A5 0%, #C8963B 100%);
        color: #16120B !important;
        font-weight: 700;
        box-shadow: 0 4px 14px rgba(217, 167, 74, 0.36);
    }
    .ia-navbar-home .ia-nav-icon { color: #EAE1CF; }
    .ia-navbar-home .ia-nav-icon:hover { color: #F5DC9B; background: rgba(212, 175, 95, 0.14); }
    .ia-navbar-home .ia-admin-nav-btn {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(229, 185, 92, 0.32);
        color: #EFE8D8;
        border-radius: 999px;
    }
    .ia-navbar-home .ia-admin-nav-btn:hover { background: #D4AF5F; border-color: #D4AF5F; color: #16120B; }
    .ia-navbar-home .ia-login-link { color: #EFE8D8; }
    .ia-navbar-home .ia-register-button {
        border-radius: 999px;
        background: linear-gradient(135deg, #F6DC9B 0%, #C9983A 100%);
        border: 1px solid rgba(229, 185, 92, 0.75);
        color: #16120B;
        font-weight: 700;
    }
    .ia-navbar-home .ia-register-button:hover { background: #FFFFFF; color: #16120B; }
    .ia-navbar-home .ia-account-button { background: rgba(25, 21, 16, 0.9); border-color: rgba(212, 175, 95, 0.45); color: #F7F1E3; }
    .ia-navbar-home .ia-menu-toggle { border-color: rgba(212, 175, 95, 0.45); }
    .ia-navbar-home .ia-menu-toggle span { background: #F7F1E3; }
    @media (max-width: 1199.98px) {
        .ia-navbar-home .navbar-collapse { background: rgba(14, 12, 10, 0.96); border-top: 1px solid rgba(212, 175, 95, 0.22); }
    }
    @media (max-width: 1199.98px) {
        .ia-navbar .navbar-collapse { max-height: calc(100vh - 76px); overflow-y: auto; padding: 14px 0 18px; background: #FFFFFF; }
        .ia-nav-links { align-items: stretch; margin-bottom: 12px; }
        .ia-nav-actions { flex-wrap: wrap; justify-content: flex-start; padding-top: 12px; border-top: 1px solid rgba(20, 20, 22, .08); }
    }
</style>
