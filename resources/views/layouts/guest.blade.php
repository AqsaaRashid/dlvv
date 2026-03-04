<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Digital Legacy Vault') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex m-0 p-0" style="background-color: #F38A8C;">
    <div class="flex w-full h-screen">

        <!-- Left Panel -->
        <div class="bg-[#F38A8C] relative flex items-center justify-center w-[525px]">

            <!-- Background Shape Image -->
            <img src="{{ asset('images/bggg.png') }}" 
                 alt="Background Shape" 
                 class="absolute object-contain opacity-90"
                 style="width: 900px; height: 560px; left: 100px;">

            <!-- Foreground Main Image -->
            <img src="{{ asset('images/loginn.png') }}" 
                 alt="Secure Password" 
                 class="relative object-contain" 
                 style="width: 538px; height: 465px; margin-left:200px;">
        </div>

        <!-- Right Area -->
        <div class="flex-1 bg-[#F38A8C] flex items-center justify-center text-white">
            {{ $slot }}
        </div>

    </div>
    <style>
        /* ============================
   RESPONSIVE FIXES (CSS ONLY)
   NO HTML CHANGES
   ============================ */
/* ============================
   FIX BLUE SCREEN ISSUE (CSS ONLY)
   ============================ */

/* Mobile & tablets */
@media (max-width: 1024px) {

    /* Force scrolling */
    body {
        overflow-y: auto !important;
        height: auto !important;
    }

    /* Prevent left panel from taking full screen */
    body > .flex > div:first-child {
        max-height: 40vh;
        overflow: hidden;
    }

    /* Ensure right slot (login) is visible */
    body > .flex > div:last-child {
        min-height: auto;
        align-items: flex-start;
    }
}

/* Phones */
@media (max-width: 640px) {

    body > .flex > div:first-child {
        max-height: 32vh;
    }
}
/* Tablets & smaller */
@media (max-width: 1024px) {

    /* Allow vertical scroll */
    body {
        overflow-y: auto;
    }

    /* Stack layout vertically */
    body > .flex {
        flex-direction: column;
        height: auto;
    }

    /* Left image panel */
    body > .flex > div:first-child {
        width: 100% !important;
        min-height: 280px;
        justify-content: center;
        padding: 20px;
    }

    /* Background shape */
    body > .flex > div:first-child img:first-child {
        width: 100%;
        height: auto;
        left: 0 !important;
        position: absolute;
    }

    /* Main image */
    body > .flex > div:first-child img:last-child {
        width: 70%;
        height: auto;
        margin-left: 0 !important;
    }

    /* Right content area */
    body > .flex > div:last-child {
        width: 100%;
        min-height: auto;
        padding: 20px 0;
    }
}

/* Mobile */
@media (max-width: 640px) {

    /* Reduce image dominance */
    body > .flex > div:first-child {
        min-height: 200px;
    }

    body > .flex > div:first-child img:last-child {
        width: 85%;
    }

    /* Ensure login card fits */
    body > .flex > div:last-child {
        padding: 16px;
    }
}

/* Very small devices */
@media (max-width: 375px) {

    body > .flex > div:first-child {
        min-height: 160px;
    }

    body > .flex > div:first-child img:last-child {
        width: 95%;
    }
}
/* ============================
   FINAL SCROLL & MOBILE FIX
   (CSS ONLY – HARD OVERRIDES)
   ============================ */

@media (max-width: 1024px) {

    /* Kill Tailwind overflow-hidden */
    body {
        overflow-y: auto !important;
        overflow-x: hidden !important;
        height: auto !important;
    }

    /* Break the h-screen lock */
    body > .flex {
        min-height: 100vh !important;
        height: auto !important;
    }

    /* Stack sections */
    body > .flex {
        flex-direction: column !important;
    }

    /* Limit image panel height */
    body > .flex > div:first-child {
        max-height: 35vh !important;
        min-height: unset !important;
        overflow: hidden !important;
    }

    /* Shrink foreground image */
    body > .flex > div:first-child img:last-child {
        max-height: 30vh !important;
        width: auto !important;
        margin-left: 0 !important;
    }

    /* Ensure login area can scroll */
    body > .flex > div:last-child {
        align-items: flex-start !important;
        padding: 24px 16px !important;
    }
}

/* Phones */
@media (max-width: 640px) {

    body > .flex > div:first-child {
        max-height: 28vh !important;
    }

    body > .flex > div:first-child img:last-child {
        max-height: 24vh !important;
    }
}
    </style>
</body>
</html>
