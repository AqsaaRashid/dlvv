<x-app-layout>

<style>
    body {
        background-color: #f8fafc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .page-wrapper {
        padding: 30px 40px;
    }

    /* Header Banner */
    .page-header {
        background: linear-gradient(135deg, #FDEDEE, #F9DCDD);
        padding: 24px 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(243,138,140,0.12);
    }

    .page-header h2 {
        margin: 0;
        font-weight: 700;
        color: #842029;
    }

    .page-header p {
        margin: 4px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    /* Card Section */
    .form-section {
        background: #ffffff;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.05);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #374151;
    }

    .form-control {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px 14px;
        transition: 0.2s ease;
    }

    .form-control:focus {
        border-color: #F38A8C;
        box-shadow: 0 0 0 3px rgba(243,138,140,0.25);
        background: #fff;
    }

    .btn-create {
        background-color: #F38A8C;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 6px 14px rgba(243,138,140,0.25);
        transition: 0.25s ease;
    }

    .btn-create:hover {
        background-color: #C96B6D;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .page-wrapper {
            padding: 20px;
        }
    }
</style>

<div class="page-wrapper">

    <!-- Header -->
    <div class="page-header">
        <h2>Create Tenant + Admin</h2>
        <p>Register a new tenant company and assign an administrator.</p>
    </div>

    <!-- Form Section -->
    <div class="form-section">

        <form method="POST" action="{{ route('super.tenants.store') }}">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-4">
                    <label>Company Name</label>
                    <input name="company_name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-4">
                    <label>Admin Name</label>
                    <input name="admin_name" class="form-control" required>
                </div>

                <div class="col-md-6 mb-4">
                    <label>Admin Email</label>
                    <input name="admin_email" type="email" class="form-control" required>
                </div>

                <div class="col-md-6 mb-4">
                    <label>Admin Password</label>
                    <input name="admin_password" type="password" class="form-control" required>
                </div>

            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-create text-white">
                    <i class="bi bi-building-add me-1"></i> Create Tenant
                </button>
            </div>

        </form>

    </div>

</div>

</x-app-layout>