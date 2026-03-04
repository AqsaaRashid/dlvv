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
        .btn-primary {
            background-color: #1e88e5;
            border-color: #1e88e5;
        }
        .btn-primary:hover {
            background-color: #1565c0;
            border-color: #1565c0;
        }
    </style>

    <div class="container my-5" style="margin-top: -20px !important;">
        <h2 class="fw-bold mb-4">Change Password for <span class="text-primary">{{ $user->name }}</span></h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.users.update-password', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">New Password:</label>
                <input name="password" type="password" required class="form-control" placeholder="Enter new password">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm Password:</label>
                <input name="password_confirmation" type="password" required class="form-control" placeholder="Re-enter new password">
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4 shadow-sm">
                    Update Password
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
