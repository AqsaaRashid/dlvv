<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Digital Legacy Vault') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: #ffffff !important;
            font-family: 'Inter', sans-serif !important;
        }

        nav {
            z-index: 60;
        }

        #sidebarOverlay {
            z-index: 50;
        }

        .layout-container {
            display: flex;
            min-height: 100vh;
            flex-wrap: nowrap !important;
            overflow-x: hidden;
        }

        .main-content-wrapper {
            width: 100%;
            background: #ffffff;
        }

        @media (min-width: 992px) {
            .main-content-wrapper {
                min-width: 950px;
            }
        }

        .table-container {
            -webkit-overflow-scrolling: touch;
        }

        /* =========================
           SIDEBAR
        ========================= */
        .sidebar {
            width: 252px;
            min-height: 100vh;
            background-color: #E6E6E6;
            padding: 18px 14px 14px 14px;
            flex-shrink: 0 !important;
            z-index: 55;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-family: 'Inter', sans-serif !important;
        }

        .sidebar-top {
            width: 100%;
        }

        /* =========================
           LOGO
        ========================= */
        .sidebar-logo {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 4px 6px 18px 6px;
        }

        .sidebar-logo-icon {
            color: #FF4B00;
            font-size: 25px;
            line-height: 1;
            margin-top: 10px;
            flex-shrink: 0;
        }

        .sidebar-logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1;
            font-family: 'Space Grotesk', sans-serif !important;
        }

        .sidebar-logo-text .brand-main {
            font-size: 28px;
            font-weight: 700;
            color: #060606;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            line-height: 1;
            margin: 0;
        }

        .sidebar-logo-text .brand-sub {
            font-size: 13.4px;
            font-weight: 500;
            color: #727272;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            line-height: 1.2;
            margin-top: 3px;
        }

        /* =========================
           NAVIGATION
        ========================= */
        .sidebar .nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: #727272;
            font-family: 'Inter', sans-serif !important;
            font-size: 12.59px;
            font-weight: 500;
            line-height: 150%;
            letter-spacing: 0;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link i {
            font-size: 13px;
            width: 14px;
            min-width: 14px;
            text-align: center;
            margin: 0;
            color: inherit;
        }

        .sidebar .nav-link:hover {
            background-color: #dcdcdc;
            color: #060606;
        }

        .sidebar .nav-link.active {
            background-color: #FF4B00;
            color: #ffffff !important;
        }

        .sidebar .nav-link.active i {
            color: #ffffff !important;
        }

        .sidebar hr {
            border: 0;
            border-top: 1px solid #d0d0d0;
            margin: 10px 6px;
            opacity: 1;
        }

        .sidebar-bottom {
            padding-top: 18px;
        }

        .sidebar-bottom .nav-link {
            color: #727272;
        }

        .sidebar-bottom .nav-link:hover {
            background-color: #dcdcdc;
            color: #060606;
        }

        /* =========================
           MOBILE SIDEBAR
        ========================= */
        @media (max-width: 640px) {
            .sidebar {
                position: fixed !important;
                left: -100% !important;
                top: 0;
                width: 252px !important;
                height: 100vh;
                z-index: 9999;
                transition: left 0.3s ease;
                overflow-y: auto !important;
                -webkit-overflow-scrolling: touch;
            }

            .sidebar.open {
                left: 0 !important;
            }

            .main-content-wrapper {
                width: 100% !important;
                min-width: unset !important;
            }

            .layout-container {
                flex-direction: column !important;
            }
        }
    </style>
</head>
<body>

<div class="d-flex layout-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-top">
            <!-- Logo -->
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon">
                    <i class="bi bi-lock-fill"></i>
                </div>
                <div class="sidebar-logo-text">
                    <div class="brand-main">DIGITAL</div>
                    <div class="brand-sub">LEGACY VAULT</div>
                </div>
            </div>

            <nav class="nav flex-column">
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('passwords.index') }}"
                   class="nav-link {{ request()->routeIs('passwords.index') ? 'active' : '' }}">
                    <i class="bi bi-bookmark"></i>
                    <span>Saved Passwords</span>
                </a>

                <a href="{{ route('passwords.create') }}"
                   class="nav-link {{ request()->routeIs('passwords.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-square"></i>
                    <span>Add New Password</span>
                </a>

                <a href="{{ route('passwords.trash') }}"
                   class="nav-link {{ request()->routeIs('passwords.trash') ? 'active' : '' }}">
                    <i class="bi bi-trash"></i>
                    <span>Trash Bin</span>
                </a>

                <hr>

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-share"></i>
                    <span>Share Access</span>
                </a>

                @role('SuperAdmin')
                <a href="{{ route('super.tenants.index') }}"
                   class="nav-link {{ request()->routeIs('super.tenants.*') ? 'active' : '' }}">
                    <i class="bi bi-folder"></i>
                    <span>Manage Companies</span>
                </a>
                @endrole

                <a href="{{ route('security.trust') }}"
                   class="nav-link {{ request()->routeIs('security.trust') ? 'active' : '' }}">
                    <i class="bi bi-shield"></i>
                    <span>Security & Trust</span>
                </a>

                <a href="{{ route('settings.index') }}"
                   class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-bottom">
            <hr>
            <a href="#"
               class="nav-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </a>

            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                @csrf
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 main-content-wrapper">
        <main class="p-4">
            @include('layouts.navigation')
            {{ $slot }}
        </main>
    </div>
</div>

<script>
    lucide.createIcons();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>