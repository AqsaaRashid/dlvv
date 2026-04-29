<x-app-layout>

<style>
    body {
        background: #F9F9F9;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        color: #111827;
    }

    .page-container {
        padding: 30px 40px;
    }

    /* HEADER */
    .page-header {
        background: #ffffff;
        padding: 22px 26px;
        border-radius: 16px;
        margin-bottom: 24px;
        border-left: 5px solid #FF4B00;
        box-shadow: 0 6px 18px rgba(0,0,0,0.04);
    }

    .page-header h2 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .page-header p {
        margin: 4px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    /* FORM CARD */
    .form-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 28px;
        border: 1px solid #f1f1f1;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
    }

    /* LABEL */
    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }

    /* INPUT */
    .form-control {
        background: #F9F9F9;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 11px 14px;
        font-size: 14px;
        transition: 0.2s ease;
        color: #111827;
    }

    .form-control:focus {
        border-color: #FF4B00;
        box-shadow: 0 0 0 3px rgba(255,75,0,0.12);
        background: #ffffff;
        outline: none;
    }

    /* BUTTON */
    .btn-primary-custom {
        background: #FF4B00;
        border: none;
        color: #fff;
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 18px rgba(255,75,0,0.18);
        transition: 0.2s ease;
    }

    .btn-primary-custom:hover {
        background: #e24300;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(255,75,0,0.22);
    }

    .btn-primary-custom:active {
        transform: translateY(0);
    }

    /* ALERT */
    .alert {
        border-radius: 10px;
        font-size: 14px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .page-container {
            padding: 18px;
        }

        .form-card {
            padding: 18px;
        }
    }
</style>

<div class="page-container">

    <!-- HEADER -->
    <div class="page-header">
        <h2>Create New User</h2>
        <p>Add a new system user and assign role permissions</p>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM -->
    <div class="form-card">

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <!-- NAME -->
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input name="name" type="text" required class="form-control" placeholder="Enter full name">
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" required class="form-control" placeholder="Enter email address">
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" required class="form-control" placeholder="Enter password">
            </div>

            <!-- ROLE -->
            <div class="mb-4">
                <label class="form-label">Assign Role</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Select Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- BUTTON -->
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn-primary-custom">
                    <i class="bi bi-person-plus"></i>
                    Add User
                </button>
            </div>

        </form>

    </div>

</div>

</x-app-layout>