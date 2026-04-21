<x-app-layout>

<style>
    body {
        background-color: #F4F4F4;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .page-wrapper {
        padding: 30px 40px;
    }

    /* Header Banner */
    .page-header {
        background: #ffffff;
        padding: 24px 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        border-left: 5px solid #FF4B00;
        box-shadow: 0 4px 10px rgba(255,75,0,0.08);
    }

    .page-header h2 {
        margin: 0;
        font-weight: 700;
        color: #FF4B00;
    }

    .page-header p {
        margin: 4px 0 0;
        color: #FF4B00;
        opacity: 0.7;
        font-size: 14px;
    }

    /* Card Section */
    .form-section {
        background: #ffffff;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 6px 16px rgba(255,75,0,0.08);
        border: 1px solid rgba(255,75,0,0.15);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #FF4B00;
    }

    .form-control {
        background: #F4F4F4;
        border: 1px solid rgba(255,75,0,0.2);
        border-radius: 10px;
        padding: 12px 14px;
        transition: 0.2s ease;
        color: #FF4B00;
    }

    .form-control:focus {
        border-color: #FF4B00;
        box-shadow: 0 0 0 3px rgba(255,75,0,0.2);
        background: #ffffff;
    }

    .btn-create {
        background-color: #FF4B00;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(255,75,0,0.25);
        transition: 0.25s ease;
    }

    .btn-create:hover {
        background-color: #FF4B00;
        transform: translateY(-2px);
        opacity: 0.9;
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