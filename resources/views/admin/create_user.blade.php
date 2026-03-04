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

        .btn-success {
            background-color: #1e88e5;
            border-color: #1e88e5;
        }

        .btn-success:hover {
            background-color: #1565c0;
            border-color: #1565c0;
        }
    </style>

    <div class="d-flex">
        

        {{-- Main content --}}
        <div class="flex-grow-1">
            <div class="container my-5" style="margin-top: -20px !important;">
                <h2 class="fw-bold mb-4">Create New User</h2>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name:</label>
                        <input name="name" type="text" required class="form-control" placeholder="Enter full name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email:</label>
                        <input name="email" type="email" required class="form-control" placeholder="Enter email address">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password:</label>
                        <input name="password" type="password" required class="form-control" placeholder="Enter password">
                    </div>
                    <div class="mb-3">
    <label class="form-label fw-semibold">Assign Role:</label>
    <select name="role" class="form-control" required>
        <option value="">-- Select Role --</option>
        @foreach($roles as $role)
            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
        @endforeach
    </select>
</div>


                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success px-4 shadow-sm">
                            Add User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
