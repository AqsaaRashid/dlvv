<x-app-layout>

<style>
    body {
        background: #F9F9F9;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        color: #111827;
    }

    .tenant-container {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px;
        margin-top: 30px;
        border: 1px solid #f1f1f1;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
    }

    /* HEADER */
    .tenant-header {
        background: #ffffff;
        border-left: 5px solid #FF4B00;
        padding: 20px;
        border-radius: 14px;
        margin-bottom: 20px;
    }

    .tenant-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
    }

    /* INFO TEXT */
    .page-subtext {
        color: #6b7280;
        font-size: 14px;
    }

    /* PRIMARY BUTTON */
    .btn-primary {
        background: #FF4B00;
        border: none;
        color: #fff;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s ease;
    }

    .btn-primary:hover {
        background: #e24300;
        transform: translateY(-2px);
    }

    /* TABLE */
    .modern-table {
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #f1f1f1;
    }

    .modern-table thead {
        background: #fafafa;
    }

    .modern-table thead th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        padding: 14px;
        border: none;
    }

    .modern-table tbody tr {
        border-top: 1px solid #f3f4f6;
        transition: 0.2s ease;
    }

    .modern-table tbody tr:hover {
        background: #fff8f5;
    }

    .modern-table td {
        padding: 14px;
        vertical-align: middle;
        font-size: 14px;
    }

    .fw-semibold {
        font-weight: 600;
        color: #111827;
    }

    .text-muted {
        color: #6b7280 !important;
        font-size: 13px;
    }

    /* DELETE BUTTON (SOFT DANGER STYLE) */
    .btn-danger {
        background: #fff;
        border: 1px solid #ef4444;
        color: #ef4444;
        border-radius: 10px;
        padding: 7px 12px;
        font-size: 13px;
        transition: 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-danger:hover {
        background: #ef4444;
        color: #fff;
        transform: translateY(-2px);
    }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6b7280;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {

        .tenant-container {
            padding: 18px;
        }

        table, thead, tbody, th, td, tr {
            display: block;
            width: 100%;
        }

        thead {
            display: none;
        }

        tbody tr {
            background: #ffffff;
            border: 1px solid #f1f1f1;
            border-radius: 14px;
            margin-bottom: 12px;
            padding: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.03);
        }

        tbody td {
            padding: 6px 0;
            border: none;
        }

        tbody td:first-child {
            font-weight: 600;
            color: #FF4B00;
        }

        .btn-primary,
        .btn-danger {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="tenant-container">

    <!-- HEADER -->
    <div class="tenant-header">
        <h2>Tenants Management</h2>
        <div class="page-subtext">
            Manage all registered tenants in your system
        </div>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- TOP BAR -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

        <span class="page-subtext">
            Overview of all tenants in the system
        </span>

        <a href="{{ route('super.tenants.create') }}" class="btn btn-primary">
            <i class="bi bi-building-add"></i>
            Create Tenant
        </a>

    </div>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table modern-table align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($tenants as $t)
                    <tr>
                        <td>{{ $t->id }}</td>
                        <td class="fw-semibold">{{ $t->name }}</td>
                        <td class="text-muted">{{ $t->slug }}</td>
                        <td class="text-center">

                            <form action="{{ route('super.tenants.destroy',$t) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this tenant?')"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger">
                                    <i class="bi bi-trash"></i>
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>
                @empty

                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                No tenants found.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

</div>

</x-app-layout>