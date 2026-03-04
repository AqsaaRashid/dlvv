<x-app-layout>
<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2c3e50;
    }
    .table-actions {
    display: flex;
    flex-direction: column;
    gap: 6px;
    align-items: center;
}
.table-url {
    max-width: 200px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
table {
    table-layout: fixed;
}
.btn-info {
    padding: 6px 8px;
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
    th:last-child,
td:last-child {
    width: 130px;
    text-align: center;
    white-space: nowrap;
}

    /* Buttons */
    .btn { font-size: 0.875rem; border-radius: 6px; padding: 6px 14px; font-weight: 500; transition: all 0.2s ease-in-out; }
    .btn-primary { background-color: #2563eb; border-color: #2563eb; color: #fff; }
    .btn-primary:hover { background-color: #1d4ed8; }
    .btn-danger { background-color: #dc2626; border-color: #dc2626; color: #fff; }
    .btn-danger:hover { background-color: #b91c1c; }
    .btn-info { background-color: #0891b2; border-color: #0891b2; color: #fff; }
    .btn-info:hover { background-color: #0e7490; }
    .btn-secondary { background-color: #6b7280; border-color: #6b7280; color: #fff; }
    .btn-secondary:hover { background-color: #4b5563; }

    /* Table */
    .table-container {
        border-radius: 12px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    th {
        background-color: #e0e7ff;
        color: #1e3a8a;
        font-weight: 600;
        padding: 12px;
        text-align: left;
    }

    td {
        padding: 10px 12px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    tr:hover {
        background-color: #f9fafb;
        transition: background 0.2s ease-in-out;
    }

    .table-actions button,
    .table-actions a {
        margin-right: 6px;
    }

    .logo-img {
        width: 40px;
        height: 40px;
        object-fit: contain;
        border-radius: 8px;
    }

    .empty-message {
        background: #eef2ff;
        border-radius: 8px;
        padding: 12px;
        color: #1e3a8a;
        font-weight: 500;
    }
    th:nth-child(4),
td:nth-child(4) {
    width: 220px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

th:nth-child(5),
td:nth-child(5) {
    width: 140px;
    white-space: nowrap;
}
td:nth-child(4) {
    font-size: 0.9rem;
}

/* =========================
   RESPONSIVE TABLE FIX
========================= */

/* Tablet & below: allow horizontal scroll */
@media (max-width: 991px) {
    .table-container {
        overflow-x: auto;
    }

    table {
        min-width: 900px;
    }
    .container-fluid {
        margin-top:5px !important;
    }
}


/* Mobile view: convert table to cards */
/* Tablet & Mobile: horizontal scroll */
@media (max-width: 991px) {
    .table-container {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
}


    table {
        min-width: 1000px; /* keeps columns readable */
    }
}
@media (max-width: 991px) {
    .container {
        max-width: 100% !important;
        padding-left: 12px;
        padding-right: 12px;
        overflow-x: visible !important;
    }
    .container-fluid {
        margin-top:5px !important;
    }
}
.container-fluid {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    padding: 20px;
    
}
/* =========================================================
   CORAL PREMIUM THEME – TABLE VIEW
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
.container-fluid{
  border:1px solid var(--theme-border) !important;
  box-shadow:0 12px 30px rgba(0,0,0,.05) !important;
}

/* Heading */
.fw-bold{
  color:#842029 !important;
}

/* Table header */
th{
  background:var(--theme-soft) !important;
  color:#842029 !important;
  font-weight:600 !important;
}

/* Table hover */
tr:hover{
  background:rgba(243,138,140,.06) !important;
}

/* Links */


/* Buttons */

/* Card View button */
.btn-secondary{
  background:var(--theme) !important;
  border-color:var(--theme) !important;
}
.btn-secondary:hover{
  background:var(--theme-hover) !important;
  border-color:var(--theme-hover) !important;
}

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

/* Category icon color override */
.text-primary{
  color:var(--theme) !important;
}

/* Badge uncategorized */
.badge.bg-secondary{
  background:var(--theme) !important;
}

/* Empty state */
.empty-message{
  background:var(--theme-soft) !important;
  color:#842029 !important;
  border:1px solid var(--theme-border);
}

/* Table border refinement */
td{
  border-bottom:1px solid var(--theme-border) !important;
}

/* Smooth scroll polish on mobile */
.table-container{
  border-radius:12px;
}
</style>

<div class="d-flex">
    <div class="flex-grow-1">
<div class="container-fluid py-4" style="margin-top:-10px;">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold">Your Passwords</h3>
                <a href="{{ route('passwords.index') }}" class="btn btn-secondary">
                    <i class="bi bi-grid"></i> Card View
                </a>
            </div>
<!-- <div class="card p-3 mb-4 shadow-sm"> -->
    <!-- <form method="GET" action="{{ route('passwords.tableView') }}" class="row g-2 align-items-end"> -->

        <!-- <div class="col-md-4">
            <label for="search" class="form-label fw-semibold">Search</label>
            <input type="text" name="search" id="search"
                value="{{ request('search') }}"
                class="form-control"
                placeholder="Search by title, username, or URL">
        </div> -->
<!-- 
        <div class="col-md-4">
            <label for="category" class="form-label fw-semibold">Category</label>
            <select name="category" id="category" class="form-select">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div> -->

        <!-- <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-50">
                <i class="bi bi-search"></i> Search
            </button>
            <a href="{{ route('passwords.tableView') }}" class="btn btn-secondary w-50">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
        </div> -->

    <!-- </form>
</div> -->

            @if($entries->count())
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>URL</th>
                                <th>Username</th>
                                <th>Password</th>
                               <th>Category</th>

                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($entries as $entry)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    
                                    <td data-label="Title">{{ $entry->title }}</td>
                                    <td data-label="URL"class="table-url">
    @if ($entry->url)
        <a href="{{ $entry->url }}" target="_blank">
            {{ $entry->url }}
        </a>
    @else
        <span class="text-muted">No URL</span>
    @endif
</td>
                                    <td data-label="Username">{{ $entry->username ?? '-' }}</td>
                                    <td data-label="Password">
    <div class="d-flex align-items-center gap-2">
        <span id="masked-password-{{ $entry->id }}">********</span>
        <button class="btn btn-sm btn-link p-0"onclick="showPasswordEntryModal({{ $entry->id }})">
            <i class="bi bi-eye"></i>
        </button>
    </div>
</td>


                                    <td data-label="Category">
    @if($entry->category)
        <div class="d-flex align-items-start gap-2">

            {{-- ICON --}}
            <i class="{{ $entry->category->icon }} fs-5 text-primary"></i>

            <div class="d-flex flex-column">

                {{-- CATEGORY NAME --}}
                <span class="fw-semibold text-dark">
                    {{ $entry->category->name }}
                </span>

                {{-- MAIN + SUB CATEGORY --}}
                <small class="text-muted">
                    {{ $entry->category->main_category }} 
                    — 
                    {{ $entry->category->sub_category }}
                </small>

            </div>

        </div>
    @else
        <span class="badge bg-secondary">Uncategorized</span>
    @endif
</td>

                                    
                                    <!-- <td>{{ $entry->updated_at->diffForHumans() }}</td> -->
<td data-label="Actions" class="table-actions text-center">                                        <a href="{{ route('passwords.edit', $entry->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('passwords.destroy', $entry->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"onclick="return confirm('Are you sure?')" title="Delete">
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
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-message text-center mt-4">
                    No passwords found.
                </div>
            @endif

        </div>
    </div>
</div>

@include('passwords.partials.password-confirm-modal')
@include('passwords.partials.share-modal')
@include('passwords.scripts.index-scripts')
</x-app-layout>
