<x-app-layout>

<style>
    body {
        background: #F9F9F9;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        color: #111827;
    }

    .container {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px;
        border: 1px solid #f1f1f1;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
    }

    /* HEADER */
    .gradient-header {
        background: #ffffff;
        border-left: 5px solid #FF4B00;
        padding: 22px;
        border-radius: 14px;
        margin-bottom: 28px;
    }

    .gradient-header h2 {
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .gradient-header p {
        color: #6b7280;
        margin: 0;
        font-size: 14px;
    }

    /* STATS */
    .stat-card {
        background: #ffffff;
        border: 1px solid #f1f1f1;
        border-radius: 16px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: 0.25s ease;
        box-shadow: 0 4px 14px rgba(0,0,0,0.03);
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    }

    .stat-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #fff3ed;
        color: #FF4B00;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
    }

    .stat-title {
        font-size: 13px;
        color: #6b7280;
        margin: 0;
    }

    /* BUTTONS */
    .btn-primary {
        background: #FF4B00;
        border: none;
        color: #fff;
        border-radius: 10px;
        padding: 0px 14px;
        font-size: 14px;
    }

    .btn-primary:hover {
        background: #e24300;
    }

    .btn-outline-secondary {
        border: 1px solid #d1d5db;
        color: #6b7280;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 14px;
        background: #fff;
    }

    .btn-outline-secondary:hover {
        border-color: #FF4B00;
        color: #FF4B00;
    }

    .add-user-btn {
    background: #FF4B00;
    color: #ffffff;
    border: none;
    border-radius: 12px;
    padding: 14px 18px;
    font-size: 14px;
    font-weight: 500;
    max-height: 50px !important;

    display: inline-flex;
    align-items: center;
    gap: 8px;

    box-shadow: 0 6px 16px rgba(255, 75, 0, 0.25);
    transition: all 0.2s ease;
    text-decoration: none;
    white-space: nowrap;
}

.add-user-btn:hover {
    background: #e24300;
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(255, 75, 0, 0.28);
}

.add-user-btn:active {
    transform: translateY(0px);
    box-shadow: 0 6px 14px rgba(255, 75, 0, 0.2);
}

    /* TABLE */
    .modern-table {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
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
        font-size: 14px;
        vertical-align: middle;
    }

    /* ROLE */
    .role-tag {
        display: inline-block;
        padding: 4px 10px;
        font-size: 12px;
        border-radius: 999px;
        background: #fff3ed;
        color: #FF4B00;
        font-weight: 500;
        margin-right: 5px;
    }

    /* ICON BUTTONS */
    .icon-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 3px;
        transition: 0.2s;
        color: #6b7280;
        cursor: pointer;
    }

    .icon-btn:hover {
        border-color: #FF4B00;
        color: #FF4B00;
        transform: translateY(-2px);
    }

    /* SEARCH */
    .form-control {
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        padding: 8px 12px;
        font-size: 14px;
    }

    .form-control:focus {
        border-color: #FF4B00;
        box-shadow: 0 0 0 2px rgba(255,75,0,0.1);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .container {
            padding: 18px;
        }

        .stat-card {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="container my-5">

    <!-- HEADER -->
    <div class="gradient-header text-center">
        <h2>Admin Dashboard</h2>
        <p>Manage users, roles, and system access efficiently</p>
    </div>

    <!-- STATS -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-circle">{{ $totalUsers }}</div>
                <p class="stat-title">Total Users</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-circle">{{ $adminCount }}</div>
                <p class="stat-title">Admins</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-circle">{{ $editorCount }}</div>
                <p class="stat-title">Editors</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-circle">{{ $viewerCount }}</div>
                <p class="stat-title">Users</p>
            </div>
        </div>
    </div>

    <!-- SEARCH + BUTTON -->
    <div class="d-flex justify-content-between flex-wrap gap-2 mb-4">

        <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex gap-2 flex-wrap">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search user..."
                   class="form-control">

            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Reset</a>
        </form>

      <a href="{{ route('admin.users.create') }}" class="add-user-btn">
    <i class="bi bi-person-plus-fill"></i>
    Add User
</a>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table modern-table align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Roles</th>
                    <th>Created</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        @foreach($user->roles as $role)
                            <span class="role-tag">{{ ucfirst($role->name) }}</span>
                        @endforeach
                    </td>
                    <td class="text-muted">{{ $user->created_at->diffForHumans() }}</td>
                    <td class="text-center">

                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="icon-btn">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>

                        <a href="{{ route('admin.users.edit-password', $user->id) }}" class="icon-btn">
                            <i class="bi bi-key"></i>
                        </a>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</x-app-layout>