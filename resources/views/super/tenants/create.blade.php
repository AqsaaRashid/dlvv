<x-app-layout>

<style>
    body {
        background: #F9F9F9;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        color: #111827;
    }

    .page-wrapper {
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
        font-weight: 700;
        font-size: 1.5rem;
        color: #111827;
    }

    .page-header p {
        margin: 4px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    /* FORM CARD */
    .form-section {
        background: #ffffff;
        border-radius: 18px;
        padding: 28px;
        border: 1px solid #f1f1f1;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
    }

    /* LABEL */
    label {
        font-weight: 600;
        font-size: 13px;
        color: #374151;
        margin-bottom: 6px;
        display: block;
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
    .btn-create {
        background: #FF4B00;
        border: none;
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 18px rgba(255,75,0,0.18);
        transition: 0.2s ease;
    }

    .btn-create:hover {
        background: #e24300;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(255,75,0,0.22);
    }

    .btn-create:active {
        transform: translateY(0px);
    }

    /* GRID SPACING */
    .form-group {
        margin-bottom: 18px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .page-wrapper {
            padding: 18px;
        }

        .form-section {
            padding: 18px;
        }
    }
</style>

<div class="page-wrapper">

    <!-- HEADER -->
    <div class="page-header">
        <h2>Create Tenant + Admin</h2>
        <p>Register a new tenant and assign an administrator account</p>
    </div>

    <!-- FORM -->
    <div class="form-section">

        <form method="POST" action="{{ route('super.tenants.store') }}">
            @csrf

            <div class="row">

                <div class="col-md-6 form-group">
                    <label>Company Name</label>
                    <input name="company_name" class="form-control" required>
                </div>

                <div class="col-md-6 form-group">
                    <label>Admin Name</label>
                    <input name="admin_name" class="form-control" required>
                </div>

                <div class="col-md-6 form-group">
                    <label>Admin Email</label>
                    <input name="admin_email" type="email" class="form-control" required>
                </div>

                <div class="col-md-6 form-group">
                    <label>Admin Password</label>
                    <input name="admin_password" type="password" class="form-control" required>
                </div>

            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn-create">
                    <i class="bi bi-building-add"></i>
                    Create Tenant
                </button>
            </div>

        </form>

    </div>

</div>

</x-app-layout>