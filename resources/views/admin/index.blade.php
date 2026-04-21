<x-app-layout>
<style>
    body {
        background-color: #ffffff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        background-color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(255,75,0,0.08);
        padding: 30px;
        border: 1px solid rgba(255,75,0,0.2);
    }

    .fw-bold { color: #ffffff; }

    /* ===============================
       STAT CARDS
    =============================== */
    .stat-card {
        display: flex;
        align-items: center;
        padding: 18px;
        border-radius: 14px;
        border: 1px solid rgba(255,75,0,0.2);
        transition: all 0.25s ease;
        background: #ffffff !important;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(255,75,0,0.15);
    }

    .stat-circle {
        width: 50px;
        height: 50px;
        background: #F4F4F4;
        border-radius: 12px;
        font-weight: 700;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #000;
    }

    .stat-text { margin-left: 14px; }

    .stat-title {
        font-size: 14px;
        font-weight: 700;
        color: #FF4B00;
    }

    /* ===============================
       HEADER
    =============================== */
    .gradient-header {
        background: #FF4B00;
        color: #ffffff;
        padding: 28px;
        border-radius: 16px;
        margin-bottom: 30px;
        box-shadow: 0 8px 20px rgba(255,75,0,0.25);
    }

    .gradient-header h2 {
        font-weight: 700;
        font-size: 1.7rem;
    }

    .gradient-header p { color: #ffffff; }

    /* ===============================
       BUTTONS
    =============================== */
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

    .btn-outline-secondary {
        border-radius: 10px;
        border-color: #FF4B00;
        color: #FF4B00;
    }

    .btn-outline-secondary:hover {
        background: #FF4B00;
        color: #ffffff;
    }

    .add-user-btn {
        border-radius: 14px;
        padding: 10px 20px;
        font-size: 0.95rem;
        box-shadow: 0 6px 14px rgba(255,75,0,0.25);
    }

    .add-user-btn:hover {
        transform: translateY(-3px);
        transition: 0.25s ease;
    }

    /* ===============================
       TABLE
    =============================== */
    .modern-table {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(255,75,0,0.2);
    }

    .modern-table thead {
        background: #FF4B00;
    }

    .modern-table thead th {
        font-size: 0.8rem;
        font-weight: 600;
        color: #ffffff;
        text-transform: uppercase;
        padding: 16px;
    }

    .modern-table tbody tr {
        border-bottom: 1px solid rgba(255,75,0,0.15);
    }

    .modern-table tbody tr:hover {
        background: rgba(255,75,0,0.05);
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
        background: #FF4B00;
        color: #ffffff;
    }

    /* ===============================
       ACTION BUTTONS
    =============================== */
    .icon-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        border: 1px solid #FF4B00;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        margin: 0 4px;
        cursor: pointer;
        transition: 0.2s;
        color: #FF4B00;
    }

    .icon-btn:hover {
        background: #FF4B00;
        color: #ffffff;
    }

    .btn-delete {
        background: #ffffff;
        color: #FF4B00;
    }

    .btn-delete:hover {
        background: #FF4B00;
        color: #ffffff;
    }

    .btn-edit {
        background: #ffffff;
        color: #FF4B00;
    }

    .btn-edit:hover {
        background: #FF4B00;
        color: #ffffff;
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