<x-app-layout>
<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2c3e50;
    }

    .container {
        background-color: #fff;
        border-radius: 12px;
        margin-left: 0px !important;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        padding: 30px;
    }

    .fw-bold {
        color: #1b2a4e;
        font-size: 1.5rem;
        font-weight: 600;
    }
    .social-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* 2 columns */
    gap: 12px; /* spacing between items */
}

.social-item {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 12px 16px;
    background: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.bg-blue { background-color: #f3f7fb; }
.bg-pink { background-color: #fdf2f2; }
.bg-purple { background-color: #f8f5ff; }
.bg-yellow { background-color: #fefcf5; }
.bg-green { background-color: #f6fdf6; }




    /* Buttons */
    .btn { font-size: 0.875rem; border-radius: 6px; padding: 6px 14px; font-weight: 500; transition: all 0.2s ease-in-out; }
    .btn-success { background-color: #2563eb; border-color: #2563eb; }
    .btn-success:hover { background-color: #1d4ed8; }
    .btn-danger { background-color: #dc2626; border-color: #dc2626; }
    .btn-danger:hover { background-color: #b91c1c; }
    .btn-info { background-color: #0891b2; border-color: #0891b2; color: #fff; }
    .btn-info:hover { background-color: #0e7490; }

    /* Card style */
    .card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-bottom: 100px;
    }
    .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }

    .card-section {
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 12px;
        margin-bottom: 12px;
    }
    .card-section:last-child { border-bottom: none; }
    .section-heading {
        font-weight: 600;
        color: #1e3a8a;
        margin-bottom: 6px;
    }
    /* =========================================
   SOCIAL ACCOUNTS – RESPONSIVE FIX
   ========================================= */

/* ---------- Tablets & below ---------- */
@media (max-width: 991px) {

    .social-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .social-item {
        padding: 12px;
    }
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {

    /* Stack to single column */
    .social-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    /* Improve touch spacing */
    .social-item {
        padding: 14px;
        flex-direction: row;
    }

    .social-item .fw-semibold {
        font-size: 14px;
    }

    .social-item .small {
        font-size: 12px;
    }

    /* Password + eye button spacing */
    .social-item .btn {
        padding: 4px 6px;
    }
}

/* ---------- Very small phones ---------- */
@media (max-width: 375px) {

    .social-item {
        padding: 12px;
    }

    .social-item .fw-semibold {
        font-size: 13px;
    }

    .social-item span {
        font-size: 13px;
    }
}
/* =========================================================
   CORAL PREMIUM THEME – SOCIAL GRID
   Primary: #F38A8C
   Hover: #C96B6D
   Soft: #FDEDEE
   ========================================================= */

:root{
  --theme:#F38A8C;
  --theme-hover:#C96B6D;
  --theme-soft:#FDEDEE;
  --theme-border:rgba(243,138,140,.25);
}

/* Page background */
body{
  background:#f9fafc !important;
}

/* Container */
.container{
  border:1px solid var(--theme-border) !important;
  box-shadow:0 12px 30px rgba(0,0,0,.05) !important;
}

/* Section heading */
.section-heading{
  color:#842029 !important;
}

/* Social grid cards */
.social-item{
  border:1px solid var(--theme-border) !important;
  border-radius:12px !important;
  transition:all .25s ease !important;
}

.social-item:hover{
  transform:translateY(-4px);
  box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* Platform title */
.social-item .fw-semibold{
  color:#842029 !important;
}

/* Username text */
.social-item .small{
  color:#6b7280 !important;
}

/* Eye button */
.btn-link{
  color:var(--theme) !important;
  text-decoration:none !important;
}

.btn-link:hover{
  color:var(--theme-hover) !important;
}

/* Table view button (Tailwind override) */
.bg-green-600{
  background:var(--theme) !important;
}
.bg-green-600:hover{
  background:var(--theme-hover) !important;
}

/* Pastel card backgrounds refinement */
.bg-blue,
.bg-pink,
.bg-purple,
.bg-yellow,
.bg-green{
  border:1px solid var(--theme-border) !important;
}

/* Make masked password slightly softer */
[id^="masked-social-"]{
  font-weight:500;
  letter-spacing:1px;
}

/* Responsive polish */
@media(max-width:767px){
  .container{
    padding:20px !important;
  }
}
</style>

<div class="d-flex">
    

    <div class="flex-grow-1">
        <div class="container py-4" style="margin-top:-10px;">
            
            

           <form method="GET" action="{{ route('passwords.index') }}" class="mb-4 flex justify-end">
    

    <!-- ✅ New Button -->
    <a href="{{ route('passwords.tableView') }}" 
       class="ml-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
         Table View
    </a>
   

</form>






                                    <!-- Social Accounts -->
@if($entry->socialAccounts->count())
    <div class="card-section">
        <div class="section-heading">Social Accounts</div>

        <div class="social-grid">

            @foreach($entry->socialAccounts as $acc)
<div class="social-item 
    @if($loop->index % 5 == 0) bg-blue
    @elseif($loop->index % 5 == 1) bg-pink
    @elseif($loop->index % 5 == 2) bg-purple
    @elseif($loop->index % 5 == 3) bg-yellow
    @else bg-green @endif">

                    <!-- LEFT -->
                    <div>
                        <div class="fw-semibold">{{ $acc->platform }}</div>
                        <div class="small text-muted">{{ $acc->username ?? '-' }}</div>
                    </div>

                    <!-- RIGHT -->
                    <div class="d-flex align-items-center">
                        <span id="masked-social-{{ $acc->id }}">********</span>

                        <button 
                            class="btn btn-sm btn-link ms-2 no-click"onclick="showSocialPasswordModal({{ $entry->id }}, {{ $acc->id }})">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                </div>
            @endforeach

        </div>
    </div>

@else
    <div class="card-section text-muted">
        <small>No social media accounts added.</small>
    </div>
@endif


        </div>
    </div>
</div>

@include('passwords.partials.password-confirm-modal')
@include('passwords.partials.share-modal')
@include('passwords.scripts.index-scripts')

</x-app-layout>
