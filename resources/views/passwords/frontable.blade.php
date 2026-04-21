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

    :root{
      --theme:#ff5a00;
      --theme-hover:#e65100;
      --theme-soft:#fff1e8;
      --theme-border:rgba(255,90,0,.20);
    }

    body{
      background:#f9fafc !important;
    }

    .container{
      border:1px solid var(--theme-border) !important;
      box-shadow:0 12px 30px rgba(0,0,0,.05) !important;
    }

    .fw-bold{
      color:#842029 !important;
    }

    .table thead,
    .table-light{
      background:var(--theme-soft) !important;
    }

    .table thead th{
      color:#842029 !important;
      font-weight:600 !important;
    }

    .table-hover tbody tr:hover{
      background:rgba(255,90,0,.04) !important;
    }

    a.text-primary{
      color:var(--theme) !important;
    }
    a.text-primary:hover{
      color:var(--theme-hover) !important;
    }

    .badge.bg-secondary{
      background:var(--theme) !important;
    }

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

    .spinner-border{
      color:var(--theme) !important;
    }

    .page-item.active .page-link{
      background:var(--theme) !important;
      border-color:var(--theme) !important;
    }

    .page-link{
      color:var(--theme) !important;
    }

    .page-link:hover{
      background:rgba(255,90,0,.08) !important;
    }

    .table{
      border-radius:12px;
      overflow:hidden;
    }

    /* =========================================================
       EXACT FILTER BAR LIKE SCREENSHOT
       ========================================================= */
    .filter-bar {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
        margin-bottom: 20px;
        border: 1px solid #ff8a65;
        border-radius: 2px;
        background: #ffffff;
        padding: 18px 24px;
    }

    .filter-title {
        font-size: 14px;
        font-weight: 700;
        color: #141414;
        line-height: 1;
        white-space: nowrap;
        margin-right: 10px;
        min-width: 112px;
    }

    .filter-chip {
        min-width: 154px;
        height: 34px;
        padding: 0 12px !important;
        border: 0 !important;
        border-radius: 2px !important;
        box-shadow: none !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-image: none !important;
    }

    .btn-outline-success.filter-chip {
        background: #e5f1e5 !important;
        color: #37a54a !important;
    }

    .btn-outline-success.filter-chip:hover,
    .btn-outline-success.filter-chip.active {
        background: #dcecdc !important;
        color: #2f9540 !important;
    }

    .btn-outline-danger.filter-chip {
        background: #f3efea !important;
        color: #ff5a00 !important;
    }

    .btn-outline-danger.filter-chip:hover,
    .btn-outline-danger.filter-chip.active {
        background: #ebe4dc !important;
        color: #e65100 !important;
    }

    .btn-outline-warning.filter-chip {
        background: #f8e7e7 !important;
        color: #ff2a2a !important;
    }

    .btn-outline-warning.filter-chip:hover,
    .btn-outline-warning.filter-chip.active {
        background: #f2dddd !important;
        color: #ef1d1d !important;
    }

    .filter-dropdown-wrap {
        margin-left: auto;
        position: relative;
        width: 360px;
        min-width: 360px;
    }

    .filter-dropdown-wrap::after {
        content: "";
        position: absolute;
        right: 12px;
        top: 50%;
        width: 6px;
        height: 6px;
        border-right: 1.5px solid #111111;
        border-bottom: 1.5px solid #111111;
        transform: translateY(-65%) rotate(45deg);
        pointer-events: none;
    }

    #categorySelect,
    .filter-bar select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        width: 100% !important;
        height: 34px;
        padding: 0 28px 0 10px !important;
        border: 0 !important;
        border-radius: 2px !important;
        background:  #F4F4F4 !important;
        color: #141414 !important;
        font-size: 10px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        box-shadow: none !important;
        outline: none !important;
    }

    #categorySelect:focus,
    .filter-bar select:focus {
        border: 0 !important;
        box-shadow: none !important;
        outline: none !important;
    }

    #reset {
        display: none !important;
    }

    @media (max-width: 768px) {
        .filter-bar {
            flex-wrap: wrap;
        }

        .filter-title {
            width: 100%;
            margin-right: 0;
            margin-bottom: 6px;
        }

        .filter-dropdown-wrap {
            margin-left: 0;
            width: 100%;
            min-width: 100%;
        }
    }
</style>

<div class="containerr my-2">
   

    {{-- === Filter Bar === --}}
    {{-- === Filter Bar === --}}
<div class="filter-bar mb-3">
    <div class="filter-title">Password Vault</div>

    <button class="btn btn-sm btn-outline-success filter filter-chip" data-filter="strong">Strong</button>
    <button class="btn btn-sm btn-outline-danger filter filter-chip" data-filter="weak">Weak</button>
    <button class="btn btn-sm btn-outline-warning filter filter-chip" data-filter="outdated">Outdated</button>

    <div class="filter-dropdown-wrap">
        <select id="categorySelect" class="form-select form-select-sm d-inline-block w-auto">
            <option value="">Category</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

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

    function loadPasswords(params = {}) {
        $('#loading').show();
        $.ajax({
            url: "{{ route('passwords.frontable') }}",
            data: params,
            success: function(response) {
                $('#passwordTable').html($(response).find('#passwordTable').html());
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

    $('.filter').on('click', function() {
        let filter = $(this).data('filter');
        loadPasswords({ filter: filter });
    });

    $('#categorySelect').on('change', function() {
        let category = $(this).val();
        loadPasswords({ category: category });
    });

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

    $('#reset').on('click', function() {
        loadPasswords();
    });
});
</script>