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
    /* Pastel bg colors (same as categories) */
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
    .card-clickable {
    cursor: pointer;
}

.no-click {
    pointer-events: auto !important;
}

/* =========================================
   PASSWORD CARDS – RESPONSIVE FIX
   CSS ONLY – NO HTML CHANGES
   ========================================= */

/* ---------- Tablets (≤ 991px) ---------- */
@media (max-width: 991px) {

    /* 2 cards per row */
    .row > .col-md-4 {
        flex: 0 0 50%;
        max-width: 50%;
    }

    /* Card padding balance */
    .card-body {
        padding: 18px;
    }

    /* Footer buttons spacing */
    .card .btn {
        padding: 6px 10px;
    }
    .container{
        margin-top:5px !important;
    }
}

/* ---------- Mobile (≤ 767px) ---------- */
@media (max-width: 767px) {

    /* 1 card per row */
    .row > .col-md-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    /* Card spacing */
    .card {
        margin-bottom: 20px;
    }

    /* Logo + title stack better */
    .card-section.d-flex.align-items-center {
        flex-wrap: wrap;
        gap: 10px;
    }

    .card-section img {
        width: 36px;
        height: 36px;
    }

    /* Section spacing */
    .card-section {
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    /* Notes readability */
    .card-section .small {
        font-size: 13px;
        line-height: 1.4;
    }

    /* Footer layout */
    .card .mt-auto {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    /* Action buttons full-width feel */
    .card .no-click {
        width: 100%;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 8px;
    }

    .card .no-click .btn {
        flex: 1 1 auto;
        min-width: 42px;
    }
    .container{
        margin-top:5px !important;
    }
}

/* ---------- Very small phones (≤ 375px) ---------- */
@media (max-width: 375px) {

    .fw-bold {
        font-size: 1.1rem;
    }

    .section-heading {
        font-size: 13px;
    }

    .card-section div {
        font-size: 13px;
    }

    .card .btn i {
        font-size: 14px;
    }
    .container{
        margin-top:5px !important;
    }
}
/* =========================================
   REMOVE / REDUCE GAP BETWEEN CARDS
   ========================================= */

/* Remove Bootstrap row gutter spacing */
.row {
    --bs-gutter-x: 12px;   /* horizontal gap (reduce more if needed) */
    --bs-gutter-y: 12px;   /* vertical gap */
}

/* Remove extra card bottom margin */
.card {
    margin-bottom: 0 !important;
}

/* Mobile: even tighter */
@media (max-width: 767px) {
    .row {
        --bs-gutter-y: 10px;
    }
}

/* Ultra compact option (if you want cards almost touching) */
/*
.row {
    --bs-gutter-x: 8px;
    --bs-gutter-y: 8px;
}
*/
/* =========================================================
   CORAL PREMIUM THEME – PASSWORD CARDS
   Primary: #F38A8C
   Hover: #C96B6D
   Soft BG: #FDEDEE
   ========================================================= */

:root{
  --theme:#F38A8C;
  --theme-hover:#C96B6D;
  --theme-soft:#FDEDEE;
  --theme-border:rgba(243,138,140,.25);
}

/* Page background softer */
body{
  background:#f9fafc !important;
}

/* Container refinement */
.container{
  border:1px solid var(--theme-border) !important;
  box-shadow:0 12px 30px rgba(0,0,0,.05) !important;
}

/* Heading */
.fw-bold{
  color:#842029 !important;
}

/* Cards refinement */
.card{
  border:1px solid var(--theme-border) !important;
  transition:all .25s ease !important;
}

.card:hover{
  transform:translateY(-5px) !important;
  box-shadow:0 14px 30px rgba(0,0,0,.08) !important;
}

/* Section headings */
.section-heading{
  color:#842029 !important;
}

/* Links */

/* Buttons */

/* Edit */
.btn-primary{
  background:var(--theme) !important;
  border-color:var(--theme) !important;
}
.btn-primary:hover{
  background:var(--theme-hover) !important;
  border-color:var(--theme-hover) !important;
}

/* Delete */
.btn-danger{
  background:#dc2626 !important;
  border-color:#dc2626 !important;
}
.btn-danger:hover{
  box-shadow:0 8px 16px rgba(220,38,38,.15) !important;
}

/* Share */
.btn-info{
  background:var(--theme) !important;
  border-color:var(--theme) !important;
}
.btn-info:hover{
  background:var(--theme-hover) !important;
  border-color:var(--theme-hover) !important;
}

/* Eye icon */
.btn-link{
  color:var(--theme) !important;
}
.btn-link:hover{
  color:var(--theme-hover) !important;
}

/* Pagination */
.page-item.active .page-link{
  background:var(--theme) !important;
  border-color:var(--theme) !important;
}

.page-link{
  color:var(--theme) !important;
}

.page-link:hover{
  background:rgba(243,138,140,.08) !important;
  border-color:var(--theme-border) !important;
}

/* Table view button (Tailwind one) */
.bg-green-600{
  background:var(--theme) !important;
}
.bg-green-600:hover{
  background:var(--theme-hover) !important;
}

/* Soft pastel cards refinement */
.bg-blue,
.bg-pink,
.bg-purple,
.bg-yellow,
.bg-green{
  border:1px solid var(--theme-border) !important;
}

/* Footer separator */
.border-top{
  border-color:var(--theme-border) !important;
}
/* =========================================
   FORM THEME – NO BLUE (CORAL / PREMIUM)
   ========================================= */
.btn-success{
    background-color:#C96B6D !important; 
    border: none !important;

}
.btn-success :hover{
    color: #C96B6D !important;
        border: none !important;

}

:root {
  --form-main: #F38A8C;
  --form-hover: #C96B6D;
  --form-soft: #FDEDEE;
  --form-border: #f1c6c7;
  --form-text: #2c3e50;
}

/* Labels */
.form-label {
    color: #842029;
    font-weight: 600;
    margin-bottom: 6px;
}

/* Inputs */
.form-control {
    background: #fff;
    border: 1px solid var(--form-border);
    border-radius: 10px;
    padding: 11px 14px;
    transition: all 0.2s ease;
    color: var(--form-text);
}

/* Focus state */
.form-control:focus {
    border-color: var(--form-main);
    box-shadow: 0 0 0 3px rgba(243, 138, 140, 0.15);
    background: #fff;
}

/* Select dropdown */
.form-select {
    border-radius: 10px;
    border: 1px solid var(--form-border);
}

.form-select:focus {
    border-color: var(--form-main);
    box-shadow: 0 0 0 3px rgba(243,138,140,.15);
}

/* Input group button (eye icon etc) */
.input-group .btn {
    border-radius: 10px;
    border: 1px solid var(--form-border);
}

/* Primary button (Save) */
.btn-primary {
    background: var(--form-main);
    border-color: var(--form-main);
    font-weight: 600;
}

.btn-primary:hover {
    background: var(--form-hover);
    border-color: var(--form-hover);
    transform: translateY(-1px);
}

/* Outline button (Add social) */
.btn-outline-primary {
    border: 1px solid var(--form-main);
    color: var(--form-main);
    background: transparent;
}

.btn-outline-primary:hover {
    background: var(--form-main);
    color: #fff;
}

/* Checkbox */
.form-check-input:checked {
    background-color: var(--form-main);
    border-color: var(--form-main);
}

/* Social cards */
#social-accounts-wrapper .card {
    border-radius: 12px;
    border: 1px solid var(--form-border);
    background: #fff;
}

/* Remove button */
.btn-danger {
    border-radius: 8px;
}

/* Upload icon */
.logo-upload-icon {
    color: var(--form-main);
    font-weight: 500;
}

.logo-upload-icon:hover {
    color: var(--form-hover);
}

/* Section divider */
hr {
    border-color: var(--form-border);
}

/* Heading */
h2.fw-bold {
    color: #842029;
}
/* =========================================
   TABLE VIEW – REMOVE BLUE COMPLETELY
   ========================================= */

/* Table container */
.table {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--theme-border);
}

/* Table header */
.table thead {
    background: #FDEDEE; /* soft coral */
}

.table thead th {
    color: #842029;
    font-weight: 600;
    border-bottom: 1px solid var(--theme-border);
}

/* Table rows */
.table tbody tr {
    transition: all 0.2s ease;
}

/* Hover effect */
.table tbody tr:hover {
    background: rgba(243, 138, 140, 0.08);
}

/* Table cells */
.table td {
    border-color: var(--theme-border);
    vertical-align: middle;
}

/* Remove Bootstrap blue striped rows */
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #fff !important;
}

/* Remove Bootstrap blue hover */
.table-hover > tbody > tr:hover {
    background-color: rgba(243,138,140,.08) !important;
}

/* Links inside table */
.table a {
    color: var(--theme);
    text-decoration: none;
}

.table a:hover {
    color: var(--theme-hover);
}

/* Buttons inside table */
.table .btn-primary {
    background: var(--theme) !important;
    border-color: var(--theme) !important;
}

.table .btn-primary:hover {
    background: var(--theme-hover) !important;
}

/* Pagination already fixed but ensure consistency */
.pagination .page-item.active .page-link {
    background: var(--theme);
    border-color: var(--theme);
}
</style>




<div class="d-flex">
    

    <div class="flex-grow-1">
        <div class="container py-4" style="margin-top:-10px;">
            
            

           <form method="GET" action="{{ route('passwords.index') }}" class="mb-4">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">

        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Search passwords..."
                class="form-control"
                style="max-width: 220px;"
            >

            <select name="letter" class="form-select" style="max-width: 130px;">
                <option value="">All Letters</option>
                @foreach(range('A', 'Z') as $ltr)
                    <option value="{{ $ltr }}" {{ request('letter') == $ltr ? 'selected' : '' }}>
                        {{ $ltr }}
                    </option>
                @endforeach
            </select>

            <select name="sort" class="form-select" style="max-width: 130px;">
                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A to Z</option>
                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z to A</option>
            </select>

            <button type="submit" class="btn btn-primary">
                Apply
            </button>

            <a href="{{ route('passwords.index') }}" class="btn btn-secondary">
                Reset
            </a>
        </div>

        <a href="{{ route('passwords.tableView') }}" 
           class="btn btn-success text-white">
            Table View
        </a>
    </div>
</form>




            <!-- Cards -->
            @if($entries->count())
                <div class="row">

                    @foreach ($entries as $entry)
                        <div class="col-md-4">
<div class="card shadow-sm border-0 h-100 card-clickable 
    @if($loop->index % 5 == 0) bg-blue
    @elseif($loop->index % 5 == 1) bg-pink
    @elseif($loop->index % 5 == 2) bg-purple
    @elseif($loop->index % 5 == 3) bg-yellow
    @else bg-green @endif"
    data-url="{{ route('passwords.showw', $entry->id) }}">
                             <div class="card-body d-flex flex-column">

                                    <!-- ✅ Logo + Title + URL -->
                                    <div class="card-section d-flex align-items-center">
                                        @if ($entry->logo)
                                            <img src="{{ asset('storage/' . $entry->logo) }}" 
                                                 alt="Logo" 
                                                 class="me-3 rounded" 
                                                 width="40" height="40" 
                                                 style="object-fit: contain;">
                                        @else
                                            <div class="me-3 rounded bg-light d-flex align-items-center justify-content-center" 
                                                 style="width:40px; height:40px;">
                                                <i class="bi bi-person-badge text-secondary"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $entry->title }}</h6>
                                            <small class="text-muted">
                                                @if ($entry->url)
                                                    <a href="{{ $entry->url }}" target="_blank">{{ $entry->url }}</a>
                                                @else
                                                    No URL
                                                @endif
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Username -->
                                    <div class="card-section">
                                        <div class="section-heading">Username</div>
                                        <div>{{ $entry->username ?? '-' }}</div>
                                    </div>

                                    <!-- Password -->
                                    <div class="card-section no-click">
    <div class="section-heading">Password</div>
    <div>
        <span id="masked-password-{{ $entry->id }}">********</span>
        <button class="btn btn-sm btn-link p-0 ms-2"onclick="showPasswordEntryModal({{ $entry->id }})">
            <i class="bi bi-eye"></i>
        </button>
    </div>
</div>


                                    <!-- Notes -->
                                    <div class="card-section">
                                        <div class="section-heading">Notes</div>
                                        <div class="small text-muted">
                                            {{ is_array($entry->notes) ? json_encode($entry->notes) : ($entry->notes ?? 'No notes') }}
                                        </div>
                                    </div>

                                    <!-- Social Accounts -->
                                    

                                    <!-- Footer -->
<div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
    <!-- Left: Updated Time -->
    <small class="text-muted">
        Updated: {{ $entry->updated_at->diffForHumans() }}
    </small>

    <!-- Right: Action Buttons with spacing -->
    <div class="d-flex gap-2 no-click">
        <a href="{{ route('passwords.edit', $entry->id) }}" class="btn btn-sm btn-primary" title="Edit">
            <i class="bi bi-pencil-square"></i>
        </a>

        <form action="{{ route('passwords.destroy', $entry->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                    onclick="return confirm('Are you sure?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>

        <button type="button" 
        class="btn btn-sm btn-info text-white"
        title="Share"
        onclick="handleShareClick(this)"
        data-id="{{ $entry->id }}"
        data-title="{{ $entry->title }}"
        data-username="{{ $entry->username ?? '' }}"
        data-url="{{ $entry->url ?? '' }}"
        data-logo="{{ $entry->logo ?? '' }}"
        data-notes='@json($entry->notes)'>
    <i class="bi bi-share"></i>
</button>

    </div>
</div>


                                </div>
                            </div>
                               </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $entries->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="alert alert-info">No passwords saved yet. Click "Add New" to get started.</div>
            @endif

        </div>
    </div>
</div>

@include('passwords.partials.password-confirm-modal')
@include('passwords.partials.share-modal')
@include('passwords.scripts.index-scripts')

</x-app-layout>
<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".card-clickable").forEach(card => {
        card.addEventListener("click", function (e) {
            if (!e.target.closest(".no-click")) {
                window.location = this.dataset.url;
            }
        });
    });
});
</script>
