
{{-- Breeze Navigation - InkAura Studio Style --}}
<nav class="navbar navbar-expand-lg navbar-custom fixed-top"
     style="background: rgba(10, 10, 12, 0.95); backdrop-filter: blur(10px);">

    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand d-flex align-items-center"
           href="{{ route('home') }}">

            <img src="{{ asset('images/logo.jpeg') }}"
                 alt="InkAura Logo"
                 style="height: 40px; width: auto; margin-right: 10px;
                        border-radius: 50%; border: 2px solid #D4AF37;">

            <span style="font-family: 'Playfair Display', serif;
                         font-size: 1.2rem; color: #D4AF37;">
                Ink<span style="color: #F4F4F6;">Aura</span> Studio
            </span>
        </a>

        {{-- Mobile Menu Button --}}
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"
                  style="filter: invert(1);"></span>
        </button>

        {{-- Navigation Links --}}
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-center">

                {{-- Home --}}
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('home') }}"
                       style="color: #F4F4F6;">
                        Home
                    </a>
                </li>

                {{-- Shop --}}
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('shop.index') }}"
                       style="color: #F4F4F6;">
                        Shop
                    </a>
                </li>

                {{-- Logged In User --}}
                @auth
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                           href="#"
                           id="userDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false"
                           style="color: #D4AF37;">

                            {{-- User Initial --}}
                            <span class="d-inline-flex align-items-center justify-content-center me-2"
                                  style="width: 36px; height: 36px;
                                         border: 1px solid #D4AF37;
                                         border-radius: 50%;
                                         color: #D4AF37;
                                         font-weight: bold;">

                                {{ strtoupper(substr(Auth::user()->name ?? Auth::user()->username ?? 'U', 0, 1)) }}

                            </span>

                            {{-- Actual User Name --}}
                            <span>
                                {{ Auth::user()->name ?? Auth::user()->username ?? 'My Account' }}
                            </span>

                        </a>

                        {{-- Dropdown Menu --}}
                        <ul class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="userDropdown">

                            <li>
                                <h6 class="dropdown-header">
                                    Welcome, {{ Auth::user()->name ?? 'User' }}
                                </h6>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('dashboard') }}">
                                    My Dashboard
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('profile.edit') }}">
                                    Profile Settings
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            {{-- Logout --}}
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit"
                                            class="dropdown-item">
                                        Logout
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </li>

                @else

                    {{-- Guest User --}}
                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('login') }}"
                           style="color: #F4F4F6;">
                            Login
                        </a>
                    </li>

                    <li class="nav-item ms-2">
                        <a href="{{ route('register') }}"
                           class="btn btn-gold btn-sm">
                            Register
                        </a>
                    </li>

                @endauth

            </ul>
        </div>
    </div>
</nav>
