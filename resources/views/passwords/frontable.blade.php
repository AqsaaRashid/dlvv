<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2c3e50;
    }

    .container {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        padding: 30px;
    }

    .fw-bold {
        color: #1b2a4e;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .table thead {
        background-color: #f1f5ff;
    }

    .table td, .table th {
        vertical-align: middle !important;
    }

    .table img {
        width: 40px;
        height: 40px;
        border-radius: 6px;
        object-fit: contain;
    }

    .action-btn {
        border: none;
        background: none;
        cursor: pointer;
        padding: 6px;
    }

    .action-btn.edit { color: #2563eb; }
    .action-btn.delete { color: #dc2626; }
    .action-btn.share { color: #0891b2; }

    .badge-strong { background-color: #c8e6c9; color: #2e7d32; }
    .badge-weak { background-color: #ffcdd2; color: #c62828; }
    .badge-outdated { background-color: #ffe0b2; color: #ef6c00; }
    .badge {
        font-size: 12px;
        padding: 5px 8px;
        border-radius: 6px;
    }

    .filter-bar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .filter-bar select {
        border-radius: 6px;
        border: 1px solid #ccc;
        padding: 6px 10px;
        font-size: 14px;
    }

    .btn {
        font-size: 0.875rem;
        border-radius: 6px;
        padding: 6px 14px;
        font-weight: 500;
    }

    .btn-success {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .btn-success:hover {
        background-color: #1d4ed8;
    }

    /* Loading Spinner */
    #loading {
        display: none;
        text-align: center;
        margin-top: 20px;
    }
    /* =========================================================
   CORAL PREMIUM THEME – VAULT TABLE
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

/* Background */
body{
  background:#f9fafc !important;
}

/* Container polish */
.container{
  border:1px solid var(--theme-border) !important;
  box-shadow:0 12px 30px rgba(0,0,0,.05) !important;
}

/* Heading */
.fw-bold{
  color:#842029 !important;
}

/* Table header */
.table thead,
.table-light{
  background:var(--theme-soft) !important;
}

.table thead th{
  color:#842029 !important;
  font-weight:600 !important;
}

/* Row hover */
.table-hover tbody tr:hover{
  background:rgba(243,138,140,.06) !important;
}

/* Links */
a.text-primary{
  color:var(--theme) !important;
}
a.text-primary:hover{
  color:var(--theme-hover) !important;
}

/* Category badge */
.badge.bg-secondary{
  background:var(--theme) !important;
}

/* Health badges refinement */
.badge-strong{
  background:#e8f7ef !important;
  color:#1b5e20 !important;
}

.badge-weak{
  background:#fdeaea !important;
  color:#b91c1c !important;
}

.badge-outdated{
  background:#fff3e6 !important;
  color:#c2410c !important;
}

/* Action icons */
.action-btn.edit{
  color:var(--theme) !important;
}
.action-btn.edit:hover{
  color:var(--theme-hover) !important;
}

.action-btn.delete:hover{
  transform:scale(1.1);
}

.action-btn.share{
  color:var(--theme) !important;
}

/* Filter buttons */
.btn-outline-success{
  border-color:var(--theme) !important;
  color:var(--theme) !important;
}
.btn-outline-success:hover{
  background:var(--theme) !important;
  color:#fff !important;
}

.btn-outline-danger{
  border-color:#dc2626 !important;
}

.btn-outline-warning{
  border-color:#f59e0b !important;
}

.btn-outline-secondary{
  border-color:var(--theme-border) !important;
}
.btn-outline-secondary:hover{
  background:var(--theme) !important;
  color:#fff !important;
}

/* Active filter highlight */
.filter.active{
  background:var(--theme) !important;
  color:#fff !important;
  border-color:var(--theme) !important;
}

/* Dropdown refinement */
.filter-bar select{
  border:1px solid #e5e7eb !important;
}
.filter-bar select:focus{
  border-color:var(--theme) !important;
  box-shadow:0 0 0 3px rgba(243,138,140,.25) !important;
}

/* Spinner */
.spinner-border{
  color:var(--theme) !important;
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
}

/* Smooth subtle lift */
.table{
  border-radius:12px;
  overflow:hidden;
}
</style>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Password Vault</h2>
    </div>

    {{-- === Filter Bar === --}}
    <div class="filter-bar mb-3">
        <button class="btn btn-sm btn-outline-success filter" data-filter="strong">Strong</button>
        <button class="btn btn-sm btn-outline-danger filter" data-filter="weak">Weak</button>
        <button class="btn btn-sm btn-outline-warning filter" data-filter="outdated">Outdated</button>

        {{-- Category Dropdown --}}
        <select id="categorySelect" class="form-select form-select-sm d-inline-block w-auto">
            <option value=""> Category </option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
        {{-- Sort Dropdown --}}
<!-- <select id="sortSelect" class="form-select form-select-sm d-inline-block w-auto">
    <option value="">Sort: Last Updated</option>
    <option value="title_asc">Title (A–Z)</option>
    <option value="title_desc">Title (Z–A)</option>
    <option value="updated_asc">Oldest Updated</option>
    <option value="updated_desc">Newest Updated</option>
</select> -->

        {{-- Reset Button --}}
        <button id="reset" class="btn btn-sm btn-outline-secondary">Reset</button>
    </div>

    {{-- === Loading Spinner === --}}
    <div id="loading">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    {{-- === Table Section (AJAX will update this part) === --}}
    <div id="passwordTable">
        @if(isset($passwords) && $passwords->count())
            <div class="table-responsive" style="margin-top:-10px;">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Username</th>
                            <th>URL</th>
                            <th>Category</th>
                            <th>Health</th>
                            <th>Updated</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($passwords as $entry)
                            <tr>
                                

                                <td class="fw-semibold">{{ $entry->title }}</td>
                                <td>{{ $entry->username ?? '-' }}</td>

                                <td>
                                    @if($entry->url)
                                        <a href="{{ $entry->url }}" target="_blank" class="text-primary text-decoration-none">
                                            {{ Str::limit($entry->url, 25) }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-secondary">{{ $entry->category->name ?? 'Uncategorized' }}</span>
                                </td>

                                <td>
                                    @php
                                        $health = $entry->health ?? 'Needs Update';
                                    @endphp
                                    @if($health === 'Strong')
                                        <span class="badge badge-strong">Strong</span>
                                    @elseif($health === 'Weak')
                                        <span class="badge badge-weak">Weak</span>
                                    @else
                                        <span class="badge badge-outdated">Needs Update</span>
                                    @endif
                                </td>

                                <td>{{ \Carbon\Carbon::parse($entry->updated_at)->format('M d, Y') }}</td>

                                <td class="text-center">
                                    <a href="{{ route('passwords.edit', $entry->id) }}" class="action-btn edit" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('passwords.destroy', $entry->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn delete" onclick="return confirm('Delete this entry?')" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    <!-- <button type="button"
                                            class="action-btn share"
                                            title="Share"
                                            onclick="handleShareClick(this)"
                                            data-id="{{ $entry->id }}"
                                            data-title="{{ $entry->title }}"
                                            data-username="{{ $entry->username ?? '' }}"
                                            data-url="{{ $entry->url ?? '' }}"
                                            data-logo="{{ $entry->logo ?? '' }}"
                                            data-notes='{{ json_encode($entry->notes ?? "") }}'
>
                                        <i class="bi bi-share"></i>
                                    </button> -->
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $passwords->links('pagination::bootstrap-5') }}
            </div>
        
        @endif
    </div>
</div>

{{-- Reuse modals and scripts --}}
@include('passwords.partials.password-confirm-modal')
@include('passwords.partials.share-modal')
@include('passwords.scripts.index-scripts')

{{-- === AJAX SCRIPT === --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // Function to load filtered data
    function loadPasswords(params = {}) {
        $('#loading').show();
        $.ajax({
            url: "{{ route('passwords.frontable') }}",
            data: params,
            success: function(response) {
                // Replace only the table content
                $('#passwordTable').html($(response).find('#passwordTable').html());
                // ✅ Re-initialize event handlers from your modal script
if (typeof initPasswordScripts === 'function') {
    initPasswordScripts();
}

            },
            complete: function() {
                $('#loading').hide();
            },
            error: function() {
                alert('Failed to load data.');
            }
        });
    }

    // Filter by health (Strong / Weak / Outdated)
    $('.filter').on('click', function() {
        let filter = $(this).data('filter');
        loadPasswords({ filter: filter });
    });

    // Filter by category
    $('#categorySelect').on('change', function() {
        let category = $(this).val();
        loadPasswords({ category: category });
    });
    // Sort by dropdown
$('#sortSelect').on('change', function() {
    let sort = $(this).val();
    let category = $('#categorySelect').val();
    let filter = $('.filter.active').data('filter') || '';
    loadPasswords({ sort: sort, category: category, filter: filter });
});
$('.filter').on('click', function() {
    $('.filter').removeClass('active');
    $(this).addClass('active');
    let filter = $(this).data('filter');
    let sort = $('#sortSelect').val();
    let category = $('#categorySelect').val();
    loadPasswords({ filter: filter, sort: sort, category: category });
});



    // Reset filters
    $('#reset').on('click', function() {
        loadPasswords();
    });
});
</script>
