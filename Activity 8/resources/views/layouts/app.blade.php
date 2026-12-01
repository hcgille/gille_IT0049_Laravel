<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#075437">
    <meta name="description" content="Tamaraw POS - Laravel Account Management System with Authentication.">

    <title>@yield('title', 'Dashboard') | Tamaraw POS</title>

    <link rel="icon" type="image/svg+xml"
          href="{{ asset('favicon.svg') }}">

    <link rel="stylesheet"
          href="{{ asset('css/tamaraw-pos.css') }}">

    <script defer
            src="{{ asset('js/tamaraw-pos.js') }}"></script>

    <!-- Laravel Breeze: Tailwind CSS and Alpine.js -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Authentication Navigation Styling -->
    <style>
        .auth-nav-link {
            color: #f7f7f7;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 8px;
            transition: background 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .auth-nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .auth-nav-register {
            background: #e6bd45;
            color: #123e28;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s ease;
        }

        .auth-nav-register:hover {
            background: #f2cf6b;
        }

        .auth-user-name {
            color: #e6bd45;
            font-weight: 600;
            padding: 0 12px;
        }

        .auth-sidebar-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 12px;
        }

        .auth-sidebar-actions form {
            width: 100%;
        }

        .auth-sidebar-actions .auth-nav-register {
            width: 100%;
            box-sizing: border-box;
        }

        .auth-sidebar-actions .auth-nav-link {
            justify-content: center;
        }

        .auth-topbar-links {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .auth-topbar-links a {
            color: #075437;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
        }

        .auth-topbar-links a:hover {
            color: #b38c24;
        }

        .auth-topbar-register {
            background: #075437;
            color: white !important;
            padding: 9px 15px;
            border-radius: 8px;
        }

        .auth-topbar-register:hover {
            background: #0a7049;
        }

        .auth-profile-name {
            color: #075437;
            font-size: 13px;
            font-weight: 700;
        }

        .auth-avatar {
            background: #075437;
            color: #e6bd45;
            font-weight: 800;
        }

        @media (max-width: 768px) {
            .auth-topbar-links {
                gap: 6px;
            }

            .auth-topbar-links a {
                font-size: 12px;
            }

            .auth-profile-name {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar"
           id="site-sidebar"
           aria-label="Main navigation">

        <div class="sidebar-top">

            <!-- BRAND -->
            <a class="brand"
               href="{{ route('home') }}"
               aria-label="Tamaraw POS home">

                <img
                    src="{{ asset('images/tamaraw-mark.svg') }}"
                    width="45"
                    height="45"
                    alt=""
                    class="brand-symbol"
                >

                <span class="brand-copy">
                    <strong>
                        TAMARAW<span class="brand-accent">POS</span>
                    </strong>

                    <small>ACCOUNT MANAGEMENT</small>
                </span>
            </a>

            <!-- MAIN NAVIGATION -->
            <div class="sidebar-section-title">
                WORKSPACE
            </div>

            <nav class="nav-list" aria-label="Main pages">

                <!-- Home: Public -->
                <a
                    class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                    href="{{ route('home') }}"
                    @if(request()->routeIs('home'))
                        aria-current="page"
                    @endif
                >
                    @include('components.icon', ['name' => 'home'])
                    <span>Overview</span>
                </a>

                <!-- Protected Navigation -->
                @auth

                    <!-- Customers -->
                    <a
                        class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                        href="{{ route('customers.index') }}"
                        @if(request()->routeIs('customers.*'))
                            aria-current="page"
                        @endif
                    >
                        @include('components.icon', ['name' => 'customers'])
                        <span>Customer Accounts</span>
                    </a>

                    <!-- Users -->
                    <a
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                        href="{{ route('users.index') }}"
                        @if(request()->routeIs('users.*'))
                            aria-current="page"
                        @endif
                    >
                        @include('components.icon', ['name' => 'users'])
                        <span>User Accounts</span>
                    </a>

                @endauth

                <!-- About: Public -->
                <a
                    class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                    href="{{ route('about') }}"
                    @if(request()->routeIs('about'))
                        aria-current="page"
                    @endif
                >
                    @include('components.icon', ['name' => 'about'])
                    <span>About This Project</span>
                </a>

            </nav>

            <!-- QUICK ACTIONS: AUTHENTICATED USERS -->
            @auth

                <div class="sidebar-section-title quick-title">
                    QUICK ACTIONS
                </div>

                <nav class="nav-list" aria-label="Quick actions">

                    <a
                        class="nav-link nav-link-subtle"
                        href="{{ route('customers.create') }}"
                    >
                        @include('components.icon', ['name' => 'plus'])
                        <span>New customer</span>
                    </a>

                    <a
                        class="nav-link nav-link-subtle"
                        href="{{ route('users.create') }}"
                    >
                        @include('components.icon', ['name' => 'plus'])
                        <span>New user</span>
                    </a>

                </nav>

            @endauth

            <!-- AUTHENTICATION SECTION -->
            <div class="sidebar-section-title quick-title">
                ACCOUNT
            </div>

            <div class="auth-sidebar-actions">

                <!-- Logged Out -->
                @guest

                    <a
                        href="{{ route('login') }}"
                        class="auth-nav-link"
                    >
                        Login
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="auth-nav-register"
                    >
                        Create Account
                    </a>

                @endguest

                <!-- Logged In -->
                @auth

                    <div class="auth-user-name">
                        {{ Auth::user()->full_name }}
                    </div>

                    <a
                        href="{{ route('profile.edit') }}"
                        class="auth-nav-link"
                    >
                        My Profile
                    </a>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="auth-nav-register"
                        >
                            Logout
                        </button>
                    </form>

                @endauth

            </div>

        </div>

        <!-- SIDEBAR BOTTOM -->
        <div class="sidebar-bottom">

            <div class="side-credit">
                <span class="gold-star">✦</span>
                FEU-inspired student project
            </div>

        </div>

    </aside>

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div class="mobile-overlay" data-close-sidebar></div>

    <!-- MAIN PAGE COLUMN -->
    <div class="page-column">

        <!-- TOP BAR -->
        <header class="topbar">

            <div class="topbar-left">

                <button
                    class="mobile-menu"
                    type="button"
                    aria-label="Open menu"
                    aria-expanded="false"
                    aria-controls="site-sidebar"
                    data-open-sidebar
                >
                    @include('components.icon', ['name' => 'menu'])
                </button>

                <span class="breadcrumbs">

                    <span class="breadcrumb-muted">
                        Workspace
                    </span>

                    <span class="slash">/</span>

                    <strong>
                        @yield('breadcrumb', 'Overview')
                    </strong>

                </span>

            </div>

            <div class="topbar-right">

                <span class="topbar-status">
                    <span class="live-dot"></span>
                    Local workspace
                </span>

                <!-- Guest Topbar -->
                @guest

                    <div class="auth-topbar-links">

                        <a href="{{ route('login') }}">
                            Login
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="auth-topbar-register"
                        >
                            Register
                        </a>

                    </div>

                    <div class="topbar-avatar" aria-hidden="true">
                        TP
                    </div>

                @endguest

                <!-- Authenticated Topbar -->
                @auth

                    <div class="auth-topbar-links">

                        <span class="auth-profile-name">
                            {{ Auth::user()->full_name }}
                        </span>

                        <a href="{{ route('profile.edit') }}">
                            Profile
                        </a>

                    </div>

                    <div class="topbar-avatar auth-avatar"
                         aria-hidden="true">
                        {{ strtoupper(substr(Auth::user()->full_name ?? 'U', 0, 2)) }}
                    </div>

                @endauth

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="main-content" id="main-content">

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))

                <div
                    class="alert alert-success"
                    role="status"
                >

                    @include('components.icon', ['name' => 'check-circle'])

                    <span>
                        {{ session('success') }}
                    </span>

                    <button
                        type="button"
                        aria-label="Dismiss notification"
                        data-dismiss-alert
                    >
                        @include('components.icon', [
                            'name' => 'x',
                            'size' => 17
                        ])
                    </button>

                </div>

            @endif

            <!-- Individual Blade Page Content -->
            @yield('content')

        </main>

        <!-- FOOTER -->
        <footer class="footer">

            <span>
                © {{ date('Y') }} Tamaraw POS · Laravel Laboratory Project
            </span>

            <span>
                Built with <strong>green &amp; gold</strong>
                · TFA5 / TFA6 / TFA7 / TFA8
            </span>

        </footer>

    </div>

</div>

</body>
</html>
