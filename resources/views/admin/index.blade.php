<x-app-layout>

<style>
    body {
        background-color: #f9fafc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        background-color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        padding: 30px;
    }

    .fw-bold { color: #1e293b; }

    /* ===============================
       STAT CARDS
    =============================== */
    .stat-card {
        display: flex;
        align-items: center;
        padding: 18px;
        border-radius: 14px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        transition: all 0.25s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.08);
    }

    .stat-circle {
        width: 50px;
        height: 50px;
        background: #fff;
        border-radius: 12px;
        font-weight: 700;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #F38A8C;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    .stat-text { margin-left: 14px; }

    .stat-title {
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
    }

    /* ===============================
       HEADER
    =============================== */
    .gradient-header {
        background: linear-gradient(135deg, #FDEDEE, #F9DCDD);
        color: #842029;
        padding: 28px;
        border-radius: 16px;
        margin-bottom: 30px;
        box-shadow: 0 4px 14px rgba(243,138,140,0.15);
    }

    .gradient-header h2 {
        font-weight: 700;
        font-size: 1.7rem;
    }

    .gradient-header p { color: #7a2d33; }

    /* ===============================
       BUTTONS
    =============================== */
    .btn-primary {
        background-color: #F38A8C;
        border-color: #F38A8C;
    }

    .btn-primary:hover {
        background-color: #C96B6D;
        border-color: #C96B6D;
    }

    .btn-outline-secondary {
        border-radius: 10px;
    }

    .add-user-btn {
        border-radius: 14px;
        padding: 10px 20px;
        font-size: 0.95rem;
        box-shadow: 0 4px 10px rgba(243,138,140,0.25);
    }

    .add-user-btn:hover {
        transform: translateY(-3px);
        transition: 0.25s ease;
    }

    /* ===============================
       TABLE
    =============================== */
    .modern-table {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(0,0,0,0.05);
    }

    .modern-table thead {
        background: #F38A8C;
    }

    .modern-table thead th {
        font-size: 0.8rem;
        font-weight: 600;
        color: #ffffff;
        text-transform: uppercase;
        padding: 16px;
    }

    .modern-table tbody tr {
        border-bottom: 1px solid #f1f1f1;
    }

    .modern-table tbody tr:hover {
        background: #fff5f6;
        transition: 0.2s;
    }

    /* ===============================
       ROLE TAGS
    =============================== */
    .role-tag {
        padding: 6px 10px;
        font-size: 0.75rem;
        border-radius: 8px;
        font-weight: 600;
    }

    .role-tag.admin {
        background: #fde2e3;
        color: #b02a37;
    }

    .role-tag.editor {
        background: #fcebea;
        color: #842029;
    }

    .role-tag.viewer {
        background: #f1f3f5;
        color: #495057;
    }

    /* ===============================
       ACTION BUTTONS
    =============================== */
    .icon-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        margin: 0 4px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-delete {
        background: #fde2e3;
        color: #b02a37;
    }

    .btn-delete:hover {
        background: #f8cdd0;
    }

    .btn-edit {
        background: #fff0f1;
        color: #842029;
    }

    .btn-edit:hover {
        background: #fde2e3;
    }
</style>

<div class="container my-5">

    <!-- HEADER -->
    <div class="gradient-header text-center">
        <h2 class="fw-bold mb-1">Admin Dashboard</h2>
        <p class="mb-0">Manage users, roles, and passwords with ease.</p>
    </div>

    <!-- STATS -->
    <div class="row mb-4">

        <div class="col-md-3 mb-3">
            <div class="stat-card bg-light">
                <div class="stat-circle">{{ $totalUsers }}</div>
                <div class="stat-text">
                    <p class="stat-title">Total Users</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card bg-light">
                <div class="stat-circle">{{ $adminCount }}</div>
                <div class="stat-text">
                    <p class="stat-title">Admins</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card bg-light">
                <div class="stat-circle">{{ $editorCount }}</div>
                <div class="stat-text">
                    <p class="stat-title">Editors</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card bg-light">
                <div class="stat-circle">{{ $viewerCount }}</div>
                <div class="stat-text">
                    <p class="stat-title">Viewers / Users</p>
                </div>
            </div>
        </div>

    </div>

    <!-- SEARCH + ADD -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex gap-2">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search user..." 
                   class="form-control shadow-sm rounded-3">
            <button type="submit" class="btn btn-primary px-3">Search</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-3">Reset</a>
        </form>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary add-user-btn">
            <i class="bi bi-person-plus-fill me-1"></i> Add New User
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
                            <span class="role-tag {{ $role->name }}">
                                {{ ucfirst($role->name) }}
                            </span>
                        @endforeach
                    </td>
                    <td class="text-muted">{{ $user->created_at->diffForHumans() }}</td>
                    <td class="text-center">

                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="icon-btn btn-delete">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>

                        <a href="{{ route('admin.users.edit-password', $user->id) }}"
                           class="icon-btn btn-edit">
                           <i class="bi bi-key-fill"></i>
                        </a>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-4 text-muted text-center">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</x-app-layout>