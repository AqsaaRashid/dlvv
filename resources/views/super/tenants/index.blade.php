<x-app-layout>
<style>
    body {
        background-color: #F4F4F4;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .tenant-container {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 20px rgba(255,75,0,0.06);
        margin-top: 40px;
        border: 1px solid rgba(255,75,0,0.15);
    }

    /* Header */
    .tenant-header {
        background: #ffffff;
        padding: 22px;
        border-radius: 14px;
        margin-bottom: 25px;
        border-left: 5px solid #FF4B00;
        box-shadow: 0 4px 10px rgba(255,75,0,0.08);
        color: #FF4B00;
    }

    .tenant-header h2 {
        font-weight: 700;
        margin: 0;
    }

    /* Button */
    .btn-primary {
        background-color: #FF4B00;
        border-color: #FF4B00;
        color: #ffffff;
    }

    .btn-primary:hover {
        background-color: #FF4B00;
        border-color: #FF4B00;
        opacity: 0.9;
    }

    .btn-danger {
        background-color: #FF4B00;
        border-color: #FF4B00;
        color: #ffffff;
    }

    .btn-danger:hover {
        background-color: #FF4B00;
        border-color: #FF4B00;
        opacity: 0.9;
    }

    /* Table */
    .modern-table {
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #F4F4F4;
    }

    .modern-table thead {
        background: #FF4B00;
    }

    .modern-table thead th {
        color: #ffffff;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        padding: 14px;
    }

    .modern-table tbody tr {
        transition: 0.2s ease;
        border-bottom: 1px solid #F4F4F4;
    }

    .modern-table tbody tr:hover {
        background-color: #F4F4F4;
    }

    .modern-table td {
        padding: 14px;
        vertical-align: middle;
    }

    /* Text adjustments */
    .text-muted {
        color: #FF4B00 !important;
        opacity: 0.7;
    }

    /* Responsive Card Mode */
    @media (max-width: 768px) {

        table, thead, tbody, th, td, tr {
            display: block;
            width: 100%;
        }

        thead {
            display: none;
        }

        tbody tr {
            background: #ffffff;
            border: 1px solid #F4F4F4;
            border-radius: 14px;
            margin-bottom: 15px;
            padding: 15px;
            box-shadow: 0 6px 12px rgba(255,75,0,0.08);
        }

        tbody td {
            padding: 6px 0;
            border: none;
        }

        tbody td:first-child {
            font-weight: 600;
            color: #FF4B00;
        }

        tbody td:last-child {
            margin-top: 10px;
        }

        .btn {
            width: 100%;
        }
    }
</style>
<div class="tenant-container">

    <!-- Header -->
    <div class="tenant-header">
        <h2>Tenants Management</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <span class="text-muted">Manage all registered tenants below.</span>

        <a href="{{ route('super.tenants.create') }}" class="btn btn-primary">
            <i class="bi bi-building-add me-1"></i> Create Tenant
        </a>
    </div>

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
                @foreach($tenants as $t)
                    <tr>
                        <td>{{ $t->id }}</td>
                        <td class="fw-semibold">{{ $t->name }}</td>
                        <td class="text-muted">{{ $t->slug }}</td>
                        <td class="text-center">
                            <form action="{{ route('super.tenants.destroy',$t) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Delete tenant?')"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm px-3">
                                    <i class="bi bi-trash-fill me-1"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if($tenants->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No tenants found.
                        </td>
                    </tr>
                @endif

            </tbody>
        </table>
    </div>

</div>

</x-app-layout>