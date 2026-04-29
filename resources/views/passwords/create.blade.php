<x-app-layout>
    <style>
        body {
            background-color: #f5f8ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .social-card {
    background: #ffffff;
    border: 1px solid #e5e8f0;
    padding: 18px;
    border-radius: 12px;
    position: relative;
    margin-bottom: 15px;
}

.remove-social {
    position: absolute;
    top: 8px;
    right: 10px;
    cursor: pointer;
    font-size: 16px;
    color: #FF4B00;
}

.remove-social:hover {
    color: #FF4B00;
}

.add-social-btn {
    float: right;
    font-weight: 600;
    border-radius: 10px;
}


        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }
       .form-control {
    background: #f6f8fc;
    border: 1px solid #d7dce7;
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 14px;
}

.form-control:focus {
    border-color: #1e88e5;
    box-shadow: 0 0 0 3px rgba(30,136,229,0.15);
}

.input-group .btn {
    border-radius: 10px;
}
.logo-upload-icon {
    position: absolute;
    right: 12px;
    top: -8px;
    cursor: pointer;
    color: #000;
    font-size: 14px;
}

.logo-upload-icon:hover {
    opacity: 0.8;
}

.btn-outline-primary {
    border-radius: 10px;
    font-weight: 600;
    padding: 10px 18px;
}

.btn-success {
    border-radius: 10px;
    padding: 12px 24px;
    font-size: 15px;
    font-weight: 600;
}
/* ==================================
   ADD PASSWORD FORM – RESPONSIVE FIX
   CSS ONLY
   ================================== */

/* Tablets & Mobile */
@media (max-width: 991px) {

    /* Container padding reduction */
    .container {
        padding: 20px !important;
        margin-top: 0 !important;
    }

    /* Headings scale */
    h2.fw-bold {
        font-size: 1.4rem;
    }

    /* Remove floats */
    .add-social-btn {
        float: none !important;
        width: 100%;
        margin-top: 10px;
    }
}

/* Mobile */
@media (max-width: 767px) {

    /* Force all grid rows into single column */
    .row > [class*="col-"] {
        width: 100% !important;
        max-width: 100% !important;
    }

    /* Inputs spacing */
    .form-control {
        font-size: 14px;
        padding: 10px 12px;
    }

    /* Input groups stack nicely */
    .input-group {
        flex-wrap: nowrap;
    }

    /* Password eye button smaller */
    .input-group .btn {
        padding: 8px 12px;
    }

    /* Social card spacing */
    #social-accounts-wrapper .card {
        padding: 14px !important;
    }

    /* Remove button full width */
    #social-accounts-wrapper .btn-danger {
        width: 100%;
    }

    /* Save button full width */
    .btn-primary {
        width: 100%;
        text-align: center;
    }

    /* Logo upload icon reposition */
    .logo-upload-icon {
        position: static;
        display: block;
        margin-top: 6px;
        font-size: 13px;
        color: #FF4B00;
    }

    /* Checkbox spacing */
    .form-check {
        margin-top: 20px;
    }
}

/* Very small phones */
@media (max-width: 375px) {

    h2.fw-bold {
        font-size: 1.25rem;
    }

    .form-label {
        font-size: 13px;
    }

    .btn {
        font-size: 14px;
    }
}
/* =========================================================
   ORANGE THEME OVERRIDE
   Primary: #ff5a00
   Hover: #e65100
   Soft BG: #fff1e8
   ========================================================= */

:root{
  --theme:#ff5a00;
  --theme-hover:#e65100;
  --theme-soft:#fff1e8;
  --theme-border:rgba(255,90,0,.22);
}

/* Background */
body{
  background-color:#f9fafc !important;
}

/* Container polish */
.container{
  border:1px solid var(--theme-border) !important;
  box-shadow:0 12px 30px rgba(0,0,0,.05) !important;
}

/* Headings */
h2.fw-bold{
  color:#842029 !important;
}

/* Form controls */
.form-control{
  border-color:#e5e7eb !important;
  background:#fafafa !important;
}

.form-control:focus{
  border-color:var(--theme) !important;
  box-shadow:0 0 0 3px rgba(255,90,0,.18) !important;
}

/* Logo upload icon */
.logo-upload-icon{
  color:var(--theme) !important;
}
.logo-upload-icon:hover{
  color:var(--theme-hover) !important;
}

/* Primary buttons */
.btn-primary{
  background-color:var(--theme) !important;
  border-color:var(--theme) !important;
  box-shadow:0 6px 14px rgba(255,90,0,.20) !important;
}
.btn-primary:hover{
  background-color:var(--theme-hover) !important;
  border-color:var(--theme-hover) !important;
}

/* Outline primary */
.btn-outline-primary{
  border-color:var(--theme) !important;
  color:var(--theme) !important;
}
.btn-outline-primary:hover{
  background-color:var(--theme) !important;
  color:#fff !important;
}

/* Eye toggle buttons */
.btn-outline-secondary{
  border-color:#e5e7eb !important;
}
.btn-outline-secondary:hover{
  border-color:var(--theme) !important;
  color:var(--theme) !important;
  background:rgba(255,90,0,.06) !important;
}

/* Social cards */
.card{
  border-color:var(--theme-border) !important;
  border-radius:12px !important;
}

/* Remove button hover polish */
.btn-danger:hover{
  box-shadow:0 8px 16px rgba(220,38,38,.15) !important;
}

/* Section divider */
hr{
  border-color:var(--theme-border) !important;
}

/* Checkbox accent */
.form-check-input:checked{
  background-color:var(--theme) !important;
  border-color:var(--theme) !important;
}

/* Add Social button */
.add-social-btn{
  border-color:var(--theme) !important;
  color:var(--theme) !important;
}
.add-social-btn:hover{
  background-color:var(--theme) !important;
  color:#fff !important;
}

/* Subtle hover effect on cards */
.card:hover{
  box-shadow:0 10px 22px rgba(15,23,42,.08) !important;
}

/* Responsive save button full width theme */
@media(max-width:767px){
  .btn-primary{
    background-color:var(--theme) !important;
  }
}
/* Responsive save button full width theme */
@media(max-width:767px){
  .btn-primary{
    background-color:var(--theme) !important;
  }
}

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
</style>

    <div class="d-flex">
        

        {{-- Main content --}}
        <div class="flex-grow-1">
            <div class="container my-5" style="margin-top: -10px !important;">
 <!-- HEADER -->
    <div class="page-header">
        <h2>Add New Password</h2>
        <p>Add a new Password and save</p>
    </div>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('passwords.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
@csrf


    <form action="{{ route('passwords.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
    @csrf

    <!-- Row 1: Title + Logo -->
    <!-- Row 1: Title + Floating Logo Icon -->
<div class="mb-3 position-relative">

    <label class="form-label fw-semibold">Title</label>

    <!-- Title Input -->
    <input type="text" name="title" required class="form-control" placeholder="DAAM Solutions">

    <!-- Hidden file input (will be triggered by icon) -->
    <input type="file" name="logo" id="logoInput" class="d-none" accept="image/*">

    <!-- Floating upload icon (just like screenshot) -->
    <i class="bi bi-upload logo-upload-icon" onclick="document.getElementById('logoInput').click()"> Upload Logo</i>

</div>


    <!-- Row 2: Username + Password -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Username</label>
<input type="text" name="username" class="form-control" placeholder="example@gmail.com" autocomplete="off">        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
<input type="password" name="password" id="password" required class="form-control" placeholder="********" autocomplete="new-password">                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password','toggleIcon')">
                    <i class="bi bi-eye-slash" id="toggleIcon"></i>
                </button>
            </div>
        </div>
    </div>
    <!-- Row 3: URL + Category -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">URL</label>
            <input type="text" name="url" required class="form-control" placeholder="www.daamsolutions.com">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Category</label>
            <select name="category_id" class="form-control">
                <option value="">Digital Passwords</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Notes -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Notes</label>
        <textarea name="notes" class="form-control" rows="4" placeholder="Any additional notes"></textarea>
    </div>

    <!-- Social Accounts Section -->
    <!-- Social Accounts Section -->
<hr class="my-4">

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="fw-bold">Social Media Accounts</h5>

    <button type="button" class="btn btn-outline-primary add-social-btn" id="add-social-btn">
        + Add Social Account
    </button>
</div>

<div id="social-accounts-wrapper"></div>

<hr class="my-4">

<!-- Save Button -->
<div class="d-flex justify-content-start gap-3">
    <button type="submit" class="btn btn-primary px-4 shadow-sm">Save Password</button>
</div>

    <!-- Schedule Reset -->
    <div class="form-check mb-3 mt-3">
        <input class="form-check-input" type="checkbox" id="reset_scheduled" name="reset_scheduled" value="1">
        <label class="form-check-label fw-semibold" for="reset_scheduled">
            Schedule password reset after 30 days
        </label>
    </div>

</form>

            </div>
        </div>
    </div>
</x-app-layout>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Toggle Password function (works for any field)
    function togglePassword(inputId, iconId) {
        const passwordField = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        const isVisible = passwordField.type === 'text';

        passwordField.type = isVisible ? 'password' : 'text';
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    }

    // Social Accounts Dynamic Fields
    let socialIndex = 0;
    document.getElementById('add-social-btn').addEventListener('click', function() {
        let wrapper = document.getElementById('social-accounts-wrapper');

        let html = `
            <div class="card p-3 mb-2">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="social_accounts[${socialIndex}][platform]" class="form-control" placeholder="Platform (Facebook)">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="social_accounts[${socialIndex}][username]" class="form-control" placeholder="Username">
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="password" name="social_accounts[${socialIndex}][password]" id="social-password-${socialIndex}" class="form-control" placeholder="Password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('social-password-${socialIndex}', 'social-toggleIcon-${socialIndex}')" tabindex="-1">
                                <i class="bi bi-eye-slash" id="social-toggleIcon-${socialIndex}"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="social_accounts[${socialIndex}][url]" class="form-control" placeholder="URL">
                    </div>
                </div>
                <button type="button" class="btn btn-danger btn-sm mt-2" onclick="this.closest('.card').remove()">Remove</button>
            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', html);
        socialIndex++;
    });
</script>

