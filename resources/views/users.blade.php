<x-app-layout>
    <style>
        body {
            background-color: #f5f8ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }

        .fw-bold {
            color: #1b2a4e;
        }

        .btn-primary {
            background-color: #1e88e5;
            border-color: #1e88e5;
        }

        .btn-primary:hover {
            background-color: #1e3a8a;            ;
            border-color: #1565c0;
        }

        .btn-danger {
            background-color: #e53935;
            border-color: #e53935;
        }

        .table thead th {
            background-color: #1e3a8a;            ;
            color: white;
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: #f1f5fb;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        .alert {
            font-size: 0.95rem;
            padding: 0.75rem 1.25rem;
            border-radius: 6px;
        }
    </style>

    <div class="d-flex">
        {{-- Sidebar (fixed width) --}}
        <div style="width: 300px;">
            @include('components.sidebar')
        </div>

        {{-- Main content (flex-grow) --}}
        <div class="flex-grow-1">
            <div class="container my-5" style="margin-top: 80px;">
                <h2 class="fw-bold mb-3">Admin Dashboard</h2>

               

                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role(s)</th>
                                <th>Created At</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                                    <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                                   
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
