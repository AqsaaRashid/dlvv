<x-app-layout>

<style>
/* =========================================================
   DASHBOARD UI MATCH – EXACT TOP SECTION LIKE SCREENSHOT
   THEME: #ff5a00
   CSS ONLY – NO LOGIC CHANGES
   ========================================================= */

[x-cloak]{
    display:none !important;
}

body{
    background: #ffffff !important;
    font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

.flex.min-h-screen.bg-white{
    background: #ffffff !important;
}

.flex-1.bg-white.shadow-sm.flex.justify-center{
    background: #ffffff !important;
    box-shadow:none !important;
}

.w-full.max-w-6xl.p-10.rounded-tl-\[12px\].rounded-tr-\[12px\]{
    max-width:100% !important;
    background: #ffffff !important;
    padding:10px 8px 24px 8px !important;
    border-radius:0 !important;
    box-shadow:none !important;
}

/* =========================
   HEADER ROW EXACT
   ========================= */
.dashboard-topbar{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    margin-bottom:16px !important;
}

.dashboard-left{
    display:flex;
    flex-direction:column;
    align-items:flex-start;
}

.dashboard-title{
    margin:0 !important;
    font-size:24px !important;
    line-height:1.2 !important;
    font-weight:700 !important;
    color:#232547 !important;
    display:flex;
    align-items:center;
    gap:4px;
}

.wave-emoji{
    font-size:24px;
    line-height:1;
    display:inline-block;
}

.dashboard-subtitle{
    margin:4px 0 0 0 !important;
    font-size:16px !important;
    line-height:1.25 !important;
    font-weight:400 !important;
    color:#9b9b9b !important;
}

.activity-log-btn{
    background:#ff5a00 !important;
    border:1px solid #ff5a00 !important;
    color:#fff !important;
    min-width:94px !important;
    height:28px !important;
    padding:0 14px !important;
    border-radius:2px !important;
    font-size:9px !important;
    font-weight:600 !important;
    line-height:1 !important;
    box-shadow:none !important;
    transition:all 0.2s ease;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    white-space:nowrap;
}

.activity-log-btn:hover{
    background:#e65100 !important;
    border-color:#e65100 !important;
    color:#fff !important;
    transform:none !important;
    box-shadow:none !important;
}

/* =========================
   SUMMARY WRAPPER EXACT
   ========================= */
.summary-outer{
    background:#f6f6f6 !important;
    border:1px solid #dddddd !important;
    border-radius:6px !important;
    padding:12px !important;
    margin-bottom:14px !important;
}

.summary-grid{
    display:grid !important;
    grid-template-columns:repeat(4, minmax(0, 1fr)) !important;
    gap:14px !important;
    margin:0 !important;
}

.summary-card{
    min-height:56px !important;
    background: #ffffff !important;
    border:1px solid #ffffff !important;
    border-radius:6px !important;
    padding:10px 12px !important;
    display:flex !important;
    align-items:center !important;
    text-decoration:none !important;
    box-shadow:none !important;
    transition:all 0.2s ease;
}

.summary-card:hover{
    transform:none !important;
    box-shadow:none !important;
}

.summary-number{
    width:32px !important;
    height:32px !important;
    min-width:32px !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
    border-radius:4px !important;
    background:#ececec !important;
    border:1px solid #e6e6e6 !important;
    box-shadow:none !important;
    color:#222 !important;
    font-size:11px !important;
    font-weight:700 !important;
}

.summary-content{
    margin-left:10px !important;
}

.summary-status{
    margin:0 0 2px 0 !important;
    font-size:11px !important;
    line-height:1.1 !important;
    font-weight:700 !important;
}

.summary-label{
    margin:0 !important;
    font-size:10px !important;
    line-height:1.15 !important;
    font-weight:400 !important;
    color:#3f3f3f !important;
}

.status-orange{
    color:#ff5a00 !important;
}

.status-green{
    color:#38b24a !important;
}

/* neutralize old top cards */
.grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-4.gap-4{
    gap:12px !important;
    margin-bottom:14px !important;
}

.grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-4.gap-4 > a,
.grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-4.gap-4 > div{
    min-height:68px !important;
    border-radius:8px !important;
    padding:12px 14px !important;
    border:1px solid #e9e9e9 !important;
    box-shadow:none !important;
    align-items:center !important;
    transition:all 0.2s ease;
}

.grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-4.gap-4 > a:hover,
.grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-4.gap-4 > div:hover{
    box-shadow:none !important;
    transform:none !important;
}

/* =========================
   COLOR HELPERS
   ========================= */
.text-\[\#F38A8C\]{
    color:#ff5a00 !important;
}

.bg-\[\#F38A8C\]{
    background:#ff5a00 !important;
}

.hover\:bg-\[\#C96B6D\]:hover{
    background:#e65100 !important;
}

.bg-\[\#FDEDEE\]{
    background:#fff1e8 !important;
}

/* =========================
   SEARCH RESULT CARDS
   ========================= */
.grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-3.gap-4.mb-8{
    gap:14px !important;
    margin-bottom:16px !important;
}

.grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-3.gap-4.mb-8 > div{
    border-radius:10px !important;
    border:1px solid #ececec !important;
    box-shadow:none !important;
    background:#fff !important;
}

.grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-3.gap-4.mb-8 > div:hover{
    box-shadow:0 3px 10px rgba(0,0,0,0.05) !important;
    transform:translateY(-1px);
}

/* =========================
   INCLUDED SECTION STYLING
   ========================= */
.rounded-xl{
    border-radius:8px !important;
}

.rounded-2xl{
    border-radius:12px !important;
}

.shadow-sm{
    box-shadow:none !important;
}

.shadow{
    box-shadow:none !important;
}

.bg-white{
    box-shadow:none !important;
}

.btn-primary,
a.btn-primary,
button.btn-primary,
a[href*="passwords.create"],
a[href*="categories.create"]{
    background:#ff5a00 !important;
    border:1px solid #ff5a00 !important;
    color:#fff !important;
}

a[href*="passwords.create"]:hover,
a[href*="categories.create"]:hover,
.btn-primary:hover{
    background:#e65100 !important;
    border-color:#e65100 !important;
    color:#fff !important;
}

/* =========================
   ACTIVITY DRAWER
   ========================= */
.fixed.inset-0.z-50.flex.justify-end .relative.w-80{
    width:320px !important;
    background:#fff !important;
    border-left:1px solid #ededed !important;
    box-shadow:-10px 0 25px rgba(0,0,0,0.08) !important;
}

.fixed.inset-0.z-50.flex.justify-end .absolute.inset-0{
    background:rgba(0,0,0,0.35) !important;
}

.fixed.inset-0.z-50.flex.justify-end h3.text-lg.font-semibold{
    color:#111827 !important;
    font-size:18px !important;
    font-weight:700 !important;
}

.fixed.inset-0.z-50.flex.justify-end button.bg-\[\#F38A8C\]{
    background:#ff5a00 !important;
    border:1px solid #ff5a00 !important;
    border-radius:6px !important;
}

.fixed.inset-0.z-50.flex.justify-end button.bg-\[\#F38A8C\]:hover{
    background:#e65100 !important;
    border-color:#e65100 !important;
}

.w-9.h-9.flex.items-center.justify-center.rounded-full.bg-\[\#FDEDEE\]{
    background:#fff1e8 !important;
}

.h-5.w-5.text-\[\#F38A8C\]{
    color:#ff5a00 !important;
}

/* =========================
   EXPIRED PASSWORD POPUP
   ========================= */
.fixed.inset-0.z-\[9998\] .bg-white.rounded-2xl.shadow-xl{
    border-radius:16px !important;
    border:1px solid #ececec !important;
    box-shadow:0 20px 40px rgba(0,0,0,0.16) !important;
}

.fixed.inset-0.z-\[9998\] .w-16.h-16.flex.items-center.justify-center.rounded-full.bg-\[\#FDEDEE\]{
    background:#fff1e8 !important;
}

.fixed.inset-0.z-\[9998\] .h-8.w-8.text-\[\#F38A8C\]{
    color:#ff5a00 !important;
}

.fixed.inset-0.z-\[9998\] a.bg-\[\#F38A8C\]{
    background:#ff5a00 !important;
    border:1px solid #ff5a00 !important;
}

.fixed.inset-0.z-\[9998\] a.bg-\[\#F38A8C\]:hover{
    background:#e65100 !important;
    border-color:#e65100 !important;
}

.fixed.inset-0.z-\[9998\] .text-\[\#F38A8C\]{
    color:#ff5a00 !important;
}

/* =========================
   AUTO LOCK OVERLAY
   ========================= */
.fixed.inset-0.z-\[9999\] .bg-white.rounded-2xl.shadow-2xl{
    border-radius:16px !important;
    border:1px solid #ececec !important;
    box-shadow:0 20px 40px rgba(0,0,0,0.18) !important;
}

.fixed.inset-0.z-\[9999\] .w-20.h-20.flex.items-center.justify-center.rounded-full.bg-\[\#FDEDEE\]{
    background:#fff1e8 !important;
}

.fixed.inset-0.z-\[9999\] .h-10.w-10.text-\[\#F38A8C\]{
    color:#ff5a00 !important;
}

.fixed.inset-0.z-\[9999\] a.bg-\[\#F38A8C\]{
    background:#ff5a00 !important;
    border:1px solid #ff5a00 !important;
}

.fixed.inset-0.z-\[9999\] a.bg-\[\#F38A8C\]:hover{
    background:#e65100 !important;
    border-color:#e65100 !important;
}

/* =========================
   RESPONSIVE
   ========================= */
@media (max-width: 1024px) {

    .max-w-6xl.p-10 {
        padding: 14px 8px 24px 8px !important;
    }

    .summary-grid{
        grid-template-columns:repeat(2, minmax(0, 1fr)) !important;
    }

    .grid.lg\:grid-cols-3 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .fixed .w-80 {
        width: 320px;
    }

    .fixed.inset-0.z-50 {
        z-index: 9999 !important;
    }

    .fixed .w-80 {
        width: 100vw !important;
        max-width: 100vw !important;
        height: 100vh !important;
        border-radius: 0 !important;
        overflow-y: auto !important;
    }

    .fixed.inset-0.flex.justify-end {
        justify-content: flex-end;
    }

    form.flex.items-center.gap-2 {
        gap: 8px;
    }

    form input.w-72 {
        width: 220px;
    }
}

@media (max-width: 640px) {

    .dashboard-topbar{
        flex-direction:column;
        align-items:flex-start;
    }

    .activity-log-btn{
        min-width:110px !important;
    }

    .summary-grid{
        grid-template-columns:1fr !important;
    }

    .max-w-6xl.p-10 {
        padding: 12px 6px 20px 6px !important;
    }

    .grid.md\:grid-cols-2,
    .grid.lg\:grid-cols-3,
    .grid.lg\:grid-cols-4 {
        grid-template-columns: 1fr !important;
    }

    button {
        font-size: 0.85rem;
    }

    .fixed .w-80 {
        width: 100vw;
        max-width: 100vw;
    }

    .fixed .w-80.p-6 {
        padding: 16px;
    }

    .max-w-md.p-8 {
        padding: 20px;
        margin: 12px;
    }

    h2.text-2xl {
        font-size: 1.4rem;
    }

    .max-w-6xl {
        max-width: 100% !important;
        width: 100% !important;
    }

    .flex-1.bg-white.shadow-sm.flex.justify-center {
        justify-content: flex-start !important;
    }

    .w-full.max-w-6xl.p-10 {
        padding-left: 10px !important;
        padding-right: 10px !important;
        border-radius: 0 !important;
    }

    .hidden.md\:flex.items-center.ml-6 {
        display: none !important;
    }

    .sm\:hidden.bg-white.border-t.border-gray-200 form {
        gap: 10px;
    }

    .sm\:hidden.bg-white.border-t.border-gray-200 input,
    .sm\:hidden.bg-white.border-t.border-gray-200 select,
    .sm\:hidden.bg-white.border-t.border-gray-200 button {
        width: 100% !important;
    }

    .sm\:hidden.bg-white.border-t.border-gray-200 button {
        padding: 10px;
        font-size: 0.85rem;
    }
}

@media (max-width: 375px) {

    .max-w-6xl.p-10 {
        padding: 10px 4px !important;
    }

    .max-w-md.p-8 {
        padding: 16px;
    }

    .sm\:hidden.bg-white.border-t.border-gray-200 input,
    .sm\:hidden.bg-white.border-t.border-gray-200 select {
        font-size: 0.8rem;
        padding: 8px 10px;
    }
}
</style>

<div class="flex min-h-screen bg-white" x-data="{ activityOpen: false }" style="margin-top:-10px">

    <div class="flex-1 bg-white shadow-sm flex justify-center">

        <div class="w-full max-w-6xl p-10 rounded-tl-[12px] rounded-tr-[12px]">

            @if(request()->filled('search') || request()->filled('category'))
                @if($filteredPasswords->count() > 0)

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                        @foreach($filteredPasswords as $item)
                            <div
                                class="p-4 bg-white rounded-xl shadow border border-gray-100 cursor-pointer hover:shadow-md transition"
                                onclick="window.location='{{ route('passwords.index', ['id' => $item->id]) }}'">

                                <h4 class="font-bold text-gray-800 mb-1">{{ $item->title }}</h4>

                                <p class="text-[#ff5a00] text-xs mt-1">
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

            <!-- EXACT HEADER ROW -->
            <div class="dashboard-topbar"style="margin-top:20px;" >
                <div class="dashboard-left">
                    <h1 class="dashboard-title">
                        Hello {{ auth()->user()->name ?? 'Aqsa' }}<span class="wave-emoji">👋🏻</span>
                    </h1>
                    <p class="dashboard-subtitle">Let's save more passwords today!</p>
                </div>

                <button
                    @click="activityOpen = true"
                    class="activity-log-btn">
                    Activity Log
                </button>
            </div>

            <!-- EXACT SUMMARY BOX -->
            <div class="summary-outer">
                <div class="summary-grid">

                    <a href="{{ route('passwords.index') }}" class="summary-card">
                        <div class="summary-number">{{ $totalPasswords }}</div>
                        <div class="summary-content">
                            <p class="summary-status status-orange">Saved</p>
                            <p class="summary-label">Total Passwords</p>
                        </div>
                    </a>

                    <div class="summary-card">
                        <div class="summary-number">{{ $strongPasswords }}</div>
                        <div class="summary-content">
                            <p class="summary-status status-orange">Secure</p>
                            <p class="summary-label">Strong Passwords</p>
                        </div>
                    </div>

                    <a href="{{ route('passwords.weak') }}" class="summary-card">
                        <div class="summary-number">{{ $weakPasswords->count() }}</div>
                        <div class="summary-content">
                            <p class="summary-status status-orange">Detected</p>
                            <p class="summary-label">Weak Passwords</p>
                        </div>
                    </a>

                    <a href="{{ route('passwords.expired') }}" class="summary-card">
                        <div class="summary-number">{{ $expiredPasswords->count() }}</div>
                        <div class="summary-content">
                            <p class="summary-status status-orange">Outdated</p>
                            <p class="summary-label">Need Update</p>
                        </div>
                    </a>

                </div>
            </div>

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
                        class="bg-[#ff5a00] text-white px-3 py-1.5 rounded-md hover:bg-[#e65100] transition">
                        ✕
                    </button>
                </div>

                <div class="space-y-5">
                    @foreach($activities as $activity)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 flex items-center justify-center rounded-full bg-[#fff1e8]">
                                <svg class="h-5 w-5 text-[#ff5a00]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        <button @click="show = false"
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="flex justify-center mb-5">
            <div class="w-16 h-16 flex items-center justify-center rounded-full bg-[#fff1e8]">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-8 w-8 text-[#ff5a00]"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.48-1.67
                          1.71-3l-6.93-12a2 2 0 00-3.48 0l-6.93 12c-.77
                          1.33.17 3 1.77 3z" />
                </svg>
            </div>
        </div>

        <h2 class="text-xl font-bold text-gray-900 mb-2 text-center">
            Action Required
        </h2>
        <p class="text-gray-600 text-center mb-6">
            <span class="font-semibold text-[#ff5a00]">{{ $expiredPasswords->count() }}</span>
            of your saved password(s) are older than 30 days.
            Update them now to keep your vault secure.
        </p>

        <div class="flex flex-col gap-3">
            <a href="{{ route('passwords.expired') }}"
               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3
                      bg-[#ff5a00] hover:bg-[#e65100] text-white rounded-lg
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
        <div class="flex justify-center mb-6">
            <div class="w-20 h-20 flex items-center justify-center rounded-full bg-[#fff1e8] animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#ff5a00]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                  bg-[#ff5a00] hover:bg-[#e65100] text-white rounded-lg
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

            if (lastActive && (now - lastActive) >= this.timeout) {
                this.locked = true;
            }

            const resetTimer = () => {
                if (this.locked) return;

                this.locked = false;
                localStorage.setItem("vaultLastActive", Date.now());
                clearTimeout(this.timer);

                this.timer = setTimeout(() => {
                    this.locked = true;

                    fetch("/vault/lock", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name=csrf-token]').content
                        }
                    });
                }, this.timeout);
            };

            ['mousemove','keydown','click','scroll'].forEach(evt => {
                window.addEventListener(evt, resetTimer);
            });

            localStorage.setItem("vaultLastActive", Date.now());
            resetTimer();
        }
    }
}
</script>