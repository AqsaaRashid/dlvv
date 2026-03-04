<x-app-layout>

<style>
    body {
        background-color: #f9fafc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .tenant-container {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        margin-top: 40px;
    }

    /* Header */
    .tenant-header {
        background: linear-gradient(135deg, #FDEDEE, #F9DCDD);
        padding: 22px;
        border-radius: 14px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(243,138,140,0.15);
        color: #842029;
    }

    .tenant-header h2 {
        font-weight: 700;
        margin: 0;
    }

    /* Button */
    .btn-primary {
        background-color: #F38A8C;
        border-color: #F38A8C;
        box-shadow: 0 4px 10px rgba(243,138,140,0.25);
    }

    .btn-primary:hover {
        background-color: #C96B6D;
        border-color: #C96B6D;
    }

    .btn-danger {
        background-color: #dc2626;
        border-color: #dc2626;
    }

    .btn-danger:hover {
        background-color: #b91c1c;
        border-color: #b91c1c;
    }

    /* Table */
    .modern-table {
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .modern-table thead {
        background: #F38A8C;
    }

    .modern-table thead th {
        color: white;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        padding: 14px;
    }

    .modern-table tbody tr {
        transition: 0.2s ease;
    }

    .modern-table tbody tr:hover {
        background-color: #fff5f6;
    }

    .modern-table td {
        padding: 14px;
        vertical-align: middle;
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
            background: white;
            border: 1px solid #eee;
            border-radius: 14px;
            margin-bottom: 15px;
            padding: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        }

        tbody td {
            padding: 6px 0;
            border: none;
        }

        tbody td:first-child {
            font-weight: 600;
            color: #1f2937;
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