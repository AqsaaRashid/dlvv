<x-app-layout>
    <style>
        body {
            background-color: #f5f8ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
            padding: 30px;
            overflow: visible !important;
        }

        .form-title {
            color: #1b2a4e;
            font-weight: 700;
        }

        .form-label {
            color: #1b2a4e;
            font-size: 14px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            background: #f6f8fc !important;
            border: 1px solid #d7dce7 !important;
            border-radius: 10px !important;
            padding: 14px;
            font-size: 14px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #1e88e5 !important;
            box-shadow: 0 0 0 3px rgba(30,136,229,0.15) !important;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .dropdown-field {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='20' width='20' viewBox='0 0 20 20'><polygon points='0,0 20,0 10,10'/></svg>");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 13px;
            cursor: pointer;
        }

        .btn-submit {
            border-radius: 10px !important;
            padding: 12px 22px !important;
            font-weight: 600;
        }

        .btn-submit:hover {
            background-color: #1565c0 !important;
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
    </style>

    <div class="d-flex">
        <div class="flex-grow-1">
            <div class="container my-5" style="margin-top:-20px !important;">

                <h4 class="form-title mb-3">Edit Category</h4>

                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- CATEGORY NAME --}}
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" required class="form-control"
                               value="{{ old('name', $category->name) }}">
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
                    </div>

                    {{-- ICON (FULL WIDTH) --}}
                    <div class="mb-4">
                        <label class="form-label">Select Icon</label>
                        <select name="icon" class="form-select dropdown-field" required>
                            <option value="" disabled>Select Icon</option>

                            @foreach([
                                'bi bi-person-badge' => 'Identity Badge',
                                'bi bi-fingerprint' => 'Fingerprint',
                                'bi bi-shield-lock' => 'Security Shield',
                                'bi bi-file-earmark-text' => 'Document File',
                                'bi bi-folder2-open' => 'Open Folder',
                                'bi bi-archive' => 'Archive',
                                'bi bi-wallet2' => 'Wallet',
                                'bi bi-credit-card' => 'Credit Card',
                                'bi bi-bank' => 'Bank',
                                'bi bi-cloud-fill' => 'Cloud Storage',
                                'bi bi-envelope-fill' => 'Email',
                                'bi bi-globe2' => 'Online Accounts',
                                'bi bi-key-fill' => 'Password / Keys',
                                'bi bi-house-door' => 'Home / Property',
                                'bi bi-car-front-fill' => 'Vehicle',
                                'bi bi-file-earmark-lock' => 'Confidential File',
                                'bi bi-ui-checks-grid' => 'Checklist',
                                'bi bi-layers-fill' => 'Categories / Layers'
                            ] as $value => $label)
                                <option value="{{ $value }}" {{ $category->icon == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- MAIN + SUB CATEGORY (GRID) --}}
                    <div class="grid-2 mb-4">
                        <div>
                            <label class="form-label">Select Main Category</label>
                            <select id="mainCategory" name="main_category"
                                    class="form-select dropdown-field" required>
                                <option value="">Main Category</option>

                                @foreach(config('categories') as $main => $subs)
                                    <option value="{{ $main }}" {{ $category->main_category == $main ? 'selected' : '' }}>
                                        {{ $main }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Select Sub Category</label>
                            <select id="subCategory" name="sub_category"
                                    class="form-select dropdown-field" required>
                                <option value="">Sub Category</option>

                                @if($category->sub_category)
                                    <option value="{{ $category->sub_category }}" selected>
                                        {{ $category->sub_category }}
                                    </option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">Update Category</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            let data = JSON.parse(`{!! json_encode(config('categories')) !!}`);

            let main = document.getElementById("mainCategory");
            let sub = document.getElementById("subCategory");
            let currentSub = "{{ $category->sub_category }}";

            main.addEventListener("change", function () {
                let selected = this.value;
                let subs = data[selected] ?? [];

                sub.innerHTML = "<option value=''>Select Sub Category</option>";

                subs.forEach(s => {
                    sub.innerHTML += `<option value="${s}" ${s === currentSub ? "selected" : ""}>${s}</option>`;
                });
            });

            if (main.value) main.dispatchEvent(new Event('change'));
        });
    </script>
</x-app-layout>
