<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Digital legacy Vault') }}</title>

    <!-- Fonts -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
nav {
    z-index: 60;
}

.sidebar {
    z-index: 55;
}

#sidebarOverlay {
    z-index: 50;
}

.rounded-full {
    border: 2px solid #e5e7eb;
}

.shadow-sm {
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
}

.main-content-wrapper {
    width: 100%;
}

@media (min-width: 992px) {
    .main-content-wrapper {
        min-width: 950px;
    }
}

.table-container {
    -webkit-overflow-scrolling: touch;
}

.layout-container {
    flex-wrap: nowrap !important;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.sidebar {
    flex-shrink: 0 !important;
}

/* =========================
   COLOR UPDATE START
   ========================= */

.sidebar {
    width: 250px;
    min-height: 100vh;
    background-color: #F38A8C;   /* Light Coral */
    color: #FFFFFF;
    padding: 20px 10px;
}

.sidebar h5 {
    font-weight: 600;
    margin-bottom: 20px;
    color: #FFFFFF;
}

.sidebar .nav-link {
    color: #FFFFFF;
    padding: 10px 15px;
    border-radius: 6px;
    margin: 5px 0;
    transition: 0.3s ease;
}

.sidebar .nav-link.active,
.sidebar .nav-link:hover {
    background-color: #E9787B;   /* Darker Coral Hover */
}

.sidebar i {
    margin-right: 10px;
}

/* Body Background */
body {
    background-color: #FFFFFF !important;
}

/* =========================
   MOBILE SIDEBAR OVERLAY
   ========================= */

@media (max-width: 640px) {

    .sidebar {
        position: fixed !important;
        left: -100% !important;
        top: 0;
        height: 100vh;
        width: 260px !important;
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
<body class="font-sans antialiased  min-h-screen" style="background-color: #E9787B;">

<div class="d-flex layout-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h5><i class="bi bi-lock-fill"></i>  <strong> Digital Legacy Vault</strong></h5>
       <nav class="nav flex-column">
    <a href="{{ route('dashboard') }}" 
       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-house-door-fill"></i> Dashboard
    </a>

    <a href="{{ route('passwords.index') }}" 
       class="nav-link {{ request()->routeIs('passwords.*') ? 'active' : '' }}">
        <i class="bi bi-key-fill"></i> Saved Passwords
    </a>

    <a href="{{ route('passwords.create') }}" 
       class="nav-link {{ request()->routeIs('passwords.create') ? 'active' : '' }}">
        <i class="bi bi-plus-lg"></i> Add New Password
    </a>

    <a href="{{ route('passwords.trash') }}"
       class="nav-link {{ request()->routeIs('passwords.trash') ? 'active' : '' }}">
        <i class="bi bi-trash"></i>Trash Bin
    </a>

    <hr class="text-white">

    <a href="{{ route('admin.dashboard') }}" 
       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-share-fill"></i> Share Access
    </a>
    @role('SuperAdmin')
<hr class="text-white">

<a href="{{ route('super.tenants.index') }}" 
   class="nav-link {{ request()->routeIs('super.tenants.*') ? 'active' : '' }}">
    <i class="bi bi-building"></i> Manage Companies
</a>
@endrole

    <a href="{{ route('security.trust') }}" 
       class="nav-link {{ request()->routeIs('security.trust') ? 'active' : '' }}">
<i class="bi bi-shield-check me-2"></i> Security & Trust    </a>


     <a href="{{ route('settings.index') }}" 
       class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
        <i class="bi bi-gear-fill"></i> Settings
    </a>
</nav>

    </div>

    <!-- Main Content -->
<div class="flex-grow-1 main-content-wrapper">

        

        <!-- Page Content -->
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
