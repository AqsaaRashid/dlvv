<x-app-layout>

<style>
    /* ============================
   DASHBOARD RESPONSIVE FIXES
   CSS ONLY – NO HTML CHANGES
   ============================ */

/* ---------- Tablets & below ---------- */
@media (max-width: 1024px) {

    /* Reduce big padding */
    .max-w-6xl.p-10 {
        padding: 24px;
    }

    /* Summary cards grid (4 → 2) */
    .grid.lg\:grid-cols-4 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    /* Search result cards (3 → 2) */
    .grid.lg\:grid-cols-3 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    /* Drawer width */
    .fixed .w-80 {
        width: 320px;
    }
}

/* ---------- Mobile ---------- */
@media (max-width: 640px) {

    /* Container padding */
    .max-w-6xl.p-10 {
        padding: 16px;
    }

    /* All grids → single column */
    .grid.md\:grid-cols-2,
    .grid.lg\:grid-cols-3,
    .grid.lg\:grid-cols-4 {
        grid-template-columns: 1fr !important;
    }

    /* Activity Log button spacing */
    button {
        font-size: 0.85rem;
    }

    /* Drawer full width on mobile */
    .fixed .w-80 {
        width: 100vw;
        max-width: 100vw;
    }

    /* Drawer padding */
    .fixed .w-80.p-6 {
        padding: 16px;
    }

    /* Popup modals */
    .max-w-md.p-8 {
        padding: 20px;
        margin: 12px;
    }

    /* Center text better */
    h2.text-2xl {
        font-size: 1.4rem;
    }
}

/* ---------- Very small phones ---------- */
@media (max-width: 375px) {

    .max-w-6xl.p-10 {
        padding: 12px;
    }

    .max-w-md.p-8 {
        padding: 16px;
    }
}
/* ============================
   ACTIVITY LOG – MOBILE FIX
   CSS ONLY – NO HTML CHANGES
   ============================ */

/* Tablets & below */
@media (max-width: 1024px) {

    /* Ensure overlay is above sidebar */
    .fixed.inset-0.z-50 {
        z-index: 9999 !important;
    }

    /* Activity drawer panel */
    .fixed .w-80 {
        width: 100vw !important;
        max-width: 100vw !important;
        height: 100vh !important;
        border-radius: 0 !important;
    }

    /* Make drawer slide over content */
    .fixed.inset-0.flex.justify-end {
        justify-content: flex-end;
    }

    /* Allow scrolling inside activity log */
    .fixed .w-80 {
        overflow-y: auto !important;
    }
}

/* Phones */
@media (max-width: 640px) {

    /* Full screen drawer */
    .fixed .w-80 {
        width: 100vw !important;
        max-width: 100vw !important;
        height: 100vh !important;
    }
}
/* ============================
   ACTIVITY LOG BUTTON FIX
   CSS ONLY – NO HTML CHANGES
   ============================ */

@media (max-width: 640px) {

    /* Force activity log button to be visible */
    .flex.items-center.justify-end.mb-8 {
        position: sticky;
        top: 0;
        z-index: 50;
        background: white;
        padding: 8px 0;
        margin-bottom: 16px !important;
    }

    /* Make button compact */
    .flex.items-center.justify-end.mb-8 button {
        padding: 6px 12px;
        font-size: 0.75rem;
        border-radius: 999px;
    }
}
/* ============================
   SUMMARY CARDS MOBILE FIX
   CSS ONLY – NO HTML CHANGES
   ============================ */

@media (max-width: 640px) {

    /* Force full-width cards */
    .grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-4 {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }

    /* Card inner spacing */
    .grid > a,
    .grid > div {
        padding: 14px !important;
    }

    /* Text scaling */
    .grid p {
        font-size: 0.8rem;
    }

    /* Numbers smaller */
    .grid .w-12.h-12 {
        width: 40px;
        height: 40px;
        font-size: 0.9rem;
    }
}
/* ============================
   MAIN WHITE CONTAINER FIX
   MOBILE FULL WIDTH
   ============================ */
@media (max-width: 640px) {

    /* Break max-width limitation */
    .max-w-6xl {
        max-width: 100% !important;
        width: 100% !important;
    }

    /* Remove extra centering gap */
    .flex-1.bg-white.shadow-sm.flex.justify-center {
        justify-content: flex-start !important;
    }

    /* Make container edge-to-edge */
    .w-full.max-w-6xl.p-10 {
        padding-left: 12px !important;
        padding-right: 12px !important;
        border-radius: 0 !important;
    }
}
/* ============================
   SEARCH SECTION RESPONSIVE FIX
   CSS ONLY – NO HTML CHANGES
============================ */

/* Tablet adjustments */
@media (max-width: 1024px) {

    /* Search form spacing */
    form.flex.items-center.gap-2 {
        gap: 8px;
    }

    /* Slightly smaller input width */
    form input.w-72 {
        width: 220px;
    }
}

/* Mobile layout */
@media (max-width: 640px) {

    /* Hide desktop search container */
    .hidden.md\:flex.items-center.ml-6 {
        display: none !important;
    }

    /* Responsive search inside mobile drawer */
    .sm\:hidden.bg-white.border-t.border-gray-200 form {
        gap: 10px;
    }

    /* Full-width inputs */
    .sm\:hidden.bg-white.border-t.border-gray-200 input,
    .sm\:hidden.bg-white.border-t.border-gray-200 select,
    .sm\:hidden.bg-white.border-t.border-gray-200 button {
        width: 100% !important;
    }

    /* Button size */
    .sm\:hidden.bg-white.border-t.border-gray-200 button {
        padding: 10px;
        font-size: 0.85rem;
    }
}

/* Very small phones */
@media (max-width: 375px) {

    .sm\:hidden.bg-white.border-t.border-gray-200 input,
    .sm\:hidden.bg-white.border-t.border-gray-200 select {
        font-size: 0.8rem;
        padding: 8px 10px;
    }
}


</style>

    {{-- ================== DASHBOARD ================== --}}
    <div class="flex min-h-screen bg-white " x-data="{ activityOpen: false }" style="margin-top:-30px">

        <!-- Main Content -->
<!-- Main Content -->
  <div class="flex-1 bg-white shadow-sm flex justify-center">

    <!-- FIXED WIDTH INNER CONTAINER -->
    <div class="w-full max-w-6xl p-10 rounded-tl-[12px] rounded-tr-[12px]">

 @if(request()->filled('search') || request()->filled('category'))
    @if($filteredPasswords->count() > 0)

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">

            @foreach($filteredPasswords as $item)
                <div 
    class="p-4 bg-white rounded-xl shadow border border-gray-100 cursor-pointer hover:shadow-md transition"onclick="window.location='{{ route('passwords.index', ['id' => $item->id]) }}'"

>
    <h4 class="font-bold text-gray-800 mb-1">{{ $item->title }}</h4>

    <!-- <p class="text-gray-600 text-sm">
        <span class="font-semibold">Username:</span>
        {{ $item->username ?? '-' }}
    </p> -->

   <p class="text-[#F38A8C] text-xs mt-1">
    <span class="font-semibold">URL:</span>

    @if($item->url)
        <a href="{{ $item->url }}" target="_blank" class="underline">
            {{ Str::limit($item->url, 50) }}
        </a>
    @else
        <span class="text-gray-400">No URL</span>
    @endif
</p>

</div>

            @endforeach

        </div>

    @else
        <p class="text-gray-500 text-center mb-8">No results found.</p>
    @endif
@endif

           <div class="flex items-center justify-end mb-8">

    <!-- Activity Log Button (Right Aligned) -->
    <button @click="activityOpen = true" 
        class="px-4 py-2 bg-[#F38A8C] hover:bg-[#C96B6D] rounded-lg font-semibold text-sm text-white transition">
        Activity Log
    </button>

</div>








            <!-- ==== Summary Cards (Top 4) ==== -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

    <!-- Total Passwords -->
    <a href="{{ route('passwords.index') }}"
       class="flex items-center bg-[#FDEDEE] p-4 rounded-xl shadow-sm hover:shadow transition">
        
        <!-- Left Number Circle -->
        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white shadow text-[#F38A8C] font-bold text-lg">
            {{ $totalPasswords }}
        </div>

        <!-- Right Text -->
        <div class="ml-4">
            <p class="text-xs text-gray-500 font-semibold">Total Passwords</p>
            <p class="text-sm font-bold text-gray-800 mt-1">Saved</p>
        </div>
    </a>


    <!-- Strong Passwords -->
    <div class="flex items-center bg-green-50 p-4 rounded-xl shadow-sm">
        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white shadow text-green-600 font-bold text-lg">
            {{ $strongPasswords }}
        </div>

        <div class="ml-4">
            <p class="text-xs text-gray-500 font-semibold">Strong Password</p>
            <p class="text-sm font-bold text-gray-800 mt-1">Secure</p>
        </div>
    </div>


    <!-- Weak Passwords -->
    <a href="{{ route('passwords.weak') }}"
       class="flex items-center bg-red-50 p-4 rounded-xl shadow-sm hover:shadow transition">

        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white shadow text-red-600 font-bold text-lg">
            {{ $weakPasswords->count() }}
        </div>

        <div class="ml-4">
            <p class="text-xs text-gray-500 font-semibold">Weak Passwords</p>
            <p class="text-sm font-bold text-gray-800 mt-1">Detected</p>
        </div>
    </a>


    <!-- Passwords Need Update -->
    <a href="{{ route('passwords.expired') }}"
       class="flex items-center bg-yellow-50 p-4 rounded-xl shadow-sm hover:shadow transition">

        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-white shadow text-yellow-600 font-bold text-lg">
            {{ $expiredPasswords->count() }}
        </div>

        <div class="ml-4">
            <p class="text-xs text-gray-500 font-semibold">Need Update</p>
            <p class="text-sm font-bold text-gray-800 mt-1">Outdated</p>
        </div>
    </a>

</div>


            {{-- Categories --}}
            @include('passwords.frontable')

            @include('categories.dashboard')


        </div>

        <!-- Drawer -->
        <div x-show="activityOpen" class="fixed inset-0 z-50 flex justify-end" x-cloak>
            <div class="absolute inset-0 bg-black/40" @click="activityOpen = false"></div>
            <div x-transition class="relative w-80 bg-white shadow-xl p-6 overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-semibold">Recent Activity</h3>
    <button @click="activityOpen = false" 
        class="bg-[#F38A8C] text-white px-3 py-1.5 rounded-md hover:bg-[#C96B6D] transition">
        ✕
    </button>
</div>


                <div class="space-y-5">
                    @foreach($activities as $activity)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 flex items-center justify-center rounded-full bg-[#FDEDEE]">
                                <svg class="h-5 w-5 text-[#F38A8C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                        d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-700">{{ $activity->action }}</p>
                                <p class="text-xs text-gray-400">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
    </div>
    

    {{-- ================== EXPIRED PASSWORD POPUP ================== --}}
<div 
    x-data="{ show: false }" 
    x-init="
        @if($expiredPasswords->count() > 0)
            let skipReminder = localStorage.getItem('skipReminder');
            let today = new Date().toISOString().split('T')[0];
            if (skipReminder !== today) {
                setTimeout(() => { show = true }, 8000);
            }
        @endif
    "
    x-show="show"
    x-cloak
    class="fixed inset-0 z-[9998] flex items-center justify-center bg-black/60 backdrop-blur-sm"
>
    <div 
        x-transition.scale.opacity.duration.600ms
        class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8 border border-gray-100 relative"
    >
        <!-- Close Button -->
        <button @click="show = false" 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Icon -->
        <div class="flex justify-center mb-5">
            <div class="w-16 h-16 flex items-center justify-center rounded-full bg-[#FDEDEE]">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="h-8 w-8 text-[#F38A8C]" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.48-1.67 
                          1.71-3l-6.93-12a2 2 0 00-3.48 0l-6.93 12c-.77 
                          1.33.17 3 1.77 3z" />
                </svg>
            </div>
        </div>

        <!-- Heading -->
        <h2 class="text-xl font-bold text-gray-900 mb-2 text-center">
            Action Required
        </h2>
        <p class="text-gray-600 text-center mb-6">
            <span class="font-semibold text-[#F38A8C]">{{ $expiredPasswords->count() }}</span> 
            of your saved password(s) are older than 30 days.  
            Update them now to keep your vault secure.
        </p>

        <!-- Buttons -->
        <div class="flex flex-col gap-3">
            <a href="{{ route('passwords.expired') }}" 
               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 
                      bg-[#F38A8C] hover:bg-[#C96B6D] text-white rounded-lg 
                      font-semibold shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M12 4v16m8-8H4"/>
                </svg>
                Update Passwords
            </a>

            <button 
                @click="
                    localStorage.setItem('skipReminder', new Date().toISOString().split('T')[0]);
                    show = false;
                "
                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 
                       bg-gray-100 hover:bg-gray-200 text-gray-800 
                       rounded-lg font-medium transition">
                Skip for Today
            </button>
        </div>
    </div>
</div>
<!-- autolock -->
    {{-- Top Navigation --}}
    {{-- ================== AUTO LOCK OVERLAY ================== --}}
    <div 
        x-data="autoLock()" 
        x-init="start()" 
        x-show="locked"
        x-cloak
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/80 backdrop-blur-sm"
    >
        <div 
            x-transition.scale.opacity.duration.700ms
            class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 text-center border border-gray-200"
        >
            <!-- Lock Icon -->
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 flex items-center justify-center rounded-full bg-[#FDEDEE] animate-pulse">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#F38A8C]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 10V7a4 4 0 10-8 0v3m-2 
                        0a2 2 0 00-2 2v7a2 2 0 002 2h12a2 2 0 002-2v-7a2 2 0 00-2-2H6z" />
                    </svg>

                </div>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-2">
                Vault Locked
            </h2>
            <p class="text-gray-600 mb-6">
                You’ve been inactive for a while. Please re-authenticate to continue.
            </p>

            <a href="{{ route('password.confirm') }}" 
               class="inline-flex items-center justify-center gap-2 px-6 py-3 
                      bg-[#F38A8C] hover:bg-[#C96B6D] text-white rounded-lg 
                      font-semibold shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M12 11c0-1.104.896-2 2-2s2 
                          .896 2 2v1h-4v-1z M17 11v1a5 5 0 01-10 0v-1" />
                </svg>
                Unlock Now
            </a>
        </div>
    </div>


</x-app-layout>

  <script>
function autoLock() {
    return {
        locked: false,
        timer: null,
        timeout: 5 * 60 * 1000, // 5 minutes

        start() {
            let now = Date.now();
            let lastActive = localStorage.getItem("vaultLastActive");

            // If last activity was over timeout → lock immediately
            if (lastActive && (now - lastActive) >= this.timeout) {
                this.locked = true;
            }

            const resetTimer = () => {

                // 🔥 IMPORTANT: If already locked, do NOT unlock!
                if (this.locked) return;

                this.locked = false;
                localStorage.setItem("vaultLastActive", Date.now());
                clearTimeout(this.timer);

                this.timer = setTimeout(() => {
                    this.locked = true;

                    // Tell backend to lock session securely
                    fetch("/vault/lock", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name=csrf-token]').content
                        }
                    });
                }, this.timeout);
            };

            // User activity listeners
            ['mousemove','keydown','click','scroll'].forEach(evt => {
                window.addEventListener(evt, resetTimer);
            });

            // Set initial timestamp
            localStorage.setItem("vaultLastActive", Date.now());

            resetTimer();
        }
    }
}
</script>

