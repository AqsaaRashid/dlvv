<style>
/* ===============================
   PAGE
=============================== */
body {
    background: #ffffff;
    font-family: "Inter", sans-serif;
    color: #111827;
}

.dashboard-wrap {
    width: 100%;
    padding: 0;
}

/* ===============================
   TOP AREA
=============================== */
.dashboard-top {
    display: flex;
    gap: 34px;
    align-items: flex-start;
    width: 100%;
    margin-bottom: 26px;
}

.dashboard-left {
    flex: 1;
    min-width: 0;
}

.dashboard-right {
    width: 470px;
    flex-shrink: 0;
}

/* ===============================
   TOP BUTTONS
=============================== */
.top-bar {
    display: flex;
    gap: 10px;
    margin-top: 0;
    margin-bottom: 18px;
}

.top-bar .btn-primary {
    background: #ff5a0a !important;
    border: none !important;
    color: #fff !important;
    font-size: 11px;
    font-weight: 500;
    height: 35px;
    padding: 0 12px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    line-height: 1;
    box-shadow: none !important;
}

.top-bar .btn-primary i {
    font-size: 11px;
    margin: 0 !important;
}

/* ===============================
   CATEGORY SECTION
=============================== */
.category-grid {
    display: flex;
    align-items: flex-start;
    flex-wrap: nowrap;
    gap: 38px;
    margin-bottom: 0;
}
.category-card {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    padding: 0 !important;
    margin: 0;
    border-radius: 0 !important;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 86px;
    min-width: 86px;
    text-align: center;
    text-decoration: none !important;
    cursor: pointer;
}

.category-card:hover h6 {
    color: #ff5a0a;
}

.category-card .icon-wrap {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    background: #efefef;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
}

.category-card:first-child .icon-wrap {
    background: #ff5a0a;
}

.category-card i.main-icon {
    font-size: 24px;
    color: #111827;
}

.category-card:first-child i.main-icon {
    color: #ffffff;
}

.category-card h6 {
    margin: 0;
    font-size: 12px;
    line-height: 1.2;
    font-weight: 500;
    color: #111827;
}

.category-card p,
.category-actions {
    display: none !important;
}

/* ===============================
   SECURITY OVERVIEW
=============================== */
.security-box {
    background: #f9f9f9;
    border-radius: 2px;
    padding: 26px 24px;
    width: 100%;
    min-height: 145px;
    border: 1px solid #f0f0f0;
    box-shadow: none;
}

.security-box h3 {
    margin: 0 0 24px 0;
    font-size: 18px;
    font-weight: 700;
    color: #111827;
}

.security-row {
    display: flex;
    align-items: center;
    gap: 28px;
    padding: 0 0 16px 0;
    margin-bottom: 16px;
    border-bottom: 1px solid rgba(114, 114, 114, 0.22);
}

.security-row:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.security-label {
    font-size: 12px;
    color: #6b7280;
    min-width: 100px;
}

.security-value {
    font-size: 12px;
    color: #111827;
    flex: 1;
    text-align: left;
}

.security-btn,
.security-row a.security-btn,
.security-row button.security-btn {
    background: #ff5a0a !important;
    color: #fff !important;
    border: none !important;
    border-radius: 4px !important;
    font-size: 11px;
    font-weight: 500;
    width: 74px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none !important;
    box-shadow: none !important;
    padding: 0;
}

/* ===============================
   GENERATOR SECTION FULL WIDTH
=============================== */
.generator-wrap {
    width: 100%;
    margin-top: 0;
    margin-bottom: 20px;
}

.generator-top-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 12px;
}

.generator-title {
    font-size: 18px;
    font-weight: 700;
    color: #111827;
    line-height: 1.2;
    margin: 0;
}

.password-preview-box {
    width: 350px;
    height: 38px;
    display: flex;
    align-items: center;
    border: 1px solid #efefef;
    background: #f5f5f5;
    border-radius: 2px;
    overflow: hidden;
    flex-shrink: 0;
}

#generatedPassword {
    flex: 1;
    height: 38px;
    border: none !important;
    background: transparent !important;
    font-size: 14px;
    color: #8a8a8a;
    padding: 0 14px;
    box-shadow: none !important;
    outline: none !important;
}

#generatedPassword::placeholder {
    color: #8a8a8a;
    font-size: 12px;
}

#copyPassword {
    width: 42px;
    min-width: 42px;
    height: 38px;
    border: none !important;
    border-radius: 0 !important;
    background: #ff5a0a !important;
    color: #fff !important;
    box-shadow: none !important;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

#copyPassword i {
    font-size: 12px;
}

.generator-box {
    width: 100%;
    border: 1px solid #e5e7eb;
    border-radius: 2px;
    background: #fafafa;
    padding: 18px 18px 14px 18px;
    min-height: 56px;
}

.options-row {
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: nowrap;
    width: 100%;
    margin-bottom: 18px;
}

.option-check {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #555;
    white-space: nowrap;
    margin: 0;
    line-height: 1;
}

.option-check input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    width: 15px;
    height: 15px;
    border: 1px solid #d7d7d7;
    background: #fff;
    border-radius: 1px;
    position: relative;
    margin: 0;
    cursor: pointer;
    box-shadow: none;
}

.option-check input[type="checkbox"]:checked {
    background: #ff5a0a;
    border-color: #ff5a0a;
}

.option-check input[type="checkbox"]:checked::after {
    content: "✓";
    color: #fff;
    font-size: 8px;
    position: absolute;
    left: 2px;
    top: 2px;
    line-height: 1;
}

.length-group {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
    min-width: 230px;
    justify-content: flex-end;
}

.length-group label {
    font-size: 12px;
    color: #555;
    margin: 0;
    white-space: nowrap;
    line-height: 1;
}

#pwLength {
    width: 140px;
    height: 4px;
    accent-color: #ff5a0a;
    cursor: pointer;
}

.length-value-box {
    width: 22px;
    height: 15px;
    border: 1px solid #ececec;
    background: #f7f7f7;
    border-radius: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.length-value-box span {
    font-size: 12px;
    color: #b1b1b1;
    line-height: 1;
}

.strength-hide {
    display: none !important;
}

.generate-btn-row {
    margin-top: 0;
}

#generateBtn {
    width: 88px;
    height: 28px;
    border: none !important;
    border-radius: 2px !important;
    background: #ff5a0a !important;
    color: #fff !important;
    font-size: 12px;
    font-weight: 500;
    padding: 0;
    box-shadow: none !important;
    line-height: 28px;
}

/* ===============================
   SUCCESS ALERT
=============================== */
.alert-success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    padding: 8px 12px;
    border-radius: 6px;
    margin-bottom: 12px;
    font-size: 12px;
}

/* ===============================
   RESPONSIVE
=============================== */
@media (max-width: 991px) {
    .dashboard-top {
        flex-direction: column;
    }

    .dashboard-right {
        width: 100%;
    }

    .category-grid {
        flex-wrap: wrap;
        gap: 20px;
    }

    .generator-top-row {
        flex-direction: column;
        align-items: flex-start;
    }

    .password-preview-box {
        width: 100%;
        max-width: 350px;
    }

    .options-row {
        flex-wrap: wrap;
        gap: 12px;
    }

    .length-group {
        margin-left: 0;
        min-width: 100%;
        justify-content: flex-start;
    }

    #pwLength {
        width: 100%;
        max-width: 220px;
    }
}


/* ===============================
   RESPONSIVE IMPROVEMENTS
=============================== */

/* Tablets */
@media (max-width: 991px) {

    .dashboard-top {
        flex-direction: column;
        gap: 20px;
    }

    .dashboard-right {
        width: 100%;
    }

    .top-bar {
        flex-wrap: wrap;
    }

    .category-grid {
        flex-wrap: wrap;
        gap: 18px;
        justify-content: flex-start;
    }

    .generator-top-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .password-preview-box {
        width: 100%;
        max-width: 100%;
    }

    .options-row {
        flex-wrap: wrap;
        gap: 12px;
    }

    .length-group {
        width: 100%;
        justify-content: space-between;
        margin-left: 0;
    }

    #pwLength {
        width: 100%;
    }
}

/* Mobile */
@media (max-width: 576px) {

    .top-bar {
        flex-direction: column;
        width: 100%;
    }

    .top-bar .btn-primary {
        width: 100%;
        justify-content: center;
    }

    .category-grid {
        justify-content: space-between;
        gap: 14px;
    }

    .category-card {
        width: 70px;
        min-width: 70px;
    }

    .category-card .icon-wrap {
        width: 60px;
        height: 60px;
    }

    .category-card i.main-icon {
        font-size: 20px;
    }

    .category-card h6 {
        font-size: 11px;
    }

    .security-box {
        padding: 18px;
    }

    .security-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .security-btn {
        width: 100%;
    }

    .generator-title {
        font-size: 16px;
    }

    .password-preview-box {
        height: 36px;
    }

    #generatedPassword {
        font-size: 12px;
    }

    #copyPassword {
        width: 36px;
        min-width: 36px;
    }

    .options-row {
        flex-direction: column;
        align-items: flex-start;
    }

    .option-check {
        width: 100%;
    }

    .length-group {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .length-value-box {
        width: 30px;
        height: 18px;
    }

    .generate-btn-row {
        width: 100%;
    }

    #generateBtn {
        width: 100%;
        height: 34px;
    }
}

/* Extra small devices */
@media (max-width: 400px) {

    .category-grid {
        justify-content: center;
    }

    .category-card {
        width: 65px;
    }

    .category-card .icon-wrap {
        width: 55px;
        height: 55px;
    }

    .generator-title {
        font-size: 15px;
    }
}
</style>

<div class="dashboard-wrap">

    <!-- TOP ROW -->
    <div class="dashboard-top">
        <div class="dashboard-left">

            <div class="top-bar">
                <a href="{{ route('passwords.create') }}" class="btn-primary">
                    <i class="bi bi-plus-circle"></i> Add New Password
                </a>

                <a href="{{ route('categories.create') }}" class="btn-primary">
                    <i class="bi bi-plus-circle"></i> Add New Category
                </a>
            </div>

            @if(session('success'))
                <div class="alert-success">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @php $categories = $categories->take(4); @endphp

           <div class="category-grid">
    @forelse($categories as $index => $category)
        <a href="{{ route('categories.show', $category->id) }}" class="category-card">
            <div class="icon-wrap">
                <i class="{{ $category->icon ?? 'bi bi-folder' }} main-icon"></i>
            </div>
            <h6>{{ $category->name }}</h6>
        </a>
    @empty
        <p class="text-gray-500">No categories found.</p>
    @endforelse
</div>
        </div>

        <div class="dashboard-right">
            <div class="security-box">
                <h3>Security Overview</h3>

                <div class="security-row">
                    <div class="security-label">Last Backup</div>
                    <div class="security-value">
                        {{ auth()->user()->last_backup_at ? auth()->user()->last_backup_at->format('M d, h:i A') : 'Never' }}
                    </div>
                    <button type="button" onclick="openBackupModal()" class="security-btn">
                        Backup
                    </button>
                </div>

                <div class="security-row">
                    <div class="security-label">Weak Passwords</div>
<div class="security-value">{{ $weakPasswords->count() }} Found</div>                    <a href="{{ route('passwords.weak') }}" class="security-btn">
                        Update
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- FULL WIDTH GENERATOR -->
    <div class="generator-wrap">
        <div class="generator-top-row">
            <div class="generator-title">Quick Password Generator</div>

            <div class="password-preview-box">
                <input id="generatedPassword" readonly placeholder="Password" />
                <button id="copyPassword" type="button">
                    <i class="bi bi-clipboard"></i>
                </button>
            </div>
        </div>

        <div class="generator-box">
            <div class="options-row">
                <label class="option-check">
                    <input type="checkbox" checked>
                    <span>Upper Case</span>
                </label>

                <label class="option-check">
                    <input type="checkbox" checked>
                    <span>Lower Case</span>
                </label>

                <label class="option-check">
                    <input type="checkbox" checked>
                    <span>Numeric</span>
                </label>

                <label class="option-check">
                    <input type="checkbox">
                    <span>Symbols</span>
                </label>

                <div class="length-group">
                    <label>Password Length</label>
                    <input type="range" id="pwLength" min="6" max="32" value="20">
                    <div class="length-value-box">
                        <span id="pwLengthValue">20</span>
                    </div>
                </div>
            </div>

            <div class="strength-hide">
                <div class="h-2 w-full bg-gray-200 rounded-full">
                    <div id="pwStrengthFill" class="h-2 bg-green-500 w-0 transition-all"></div>
                </div>
            </div>

            
        </div>
    </div>
<div class="generate-btn-row">
                <button id="generateBtn" type="button">Generate</button>
            </div>
    @include('passwords.dashboard')
</div>

<div class="modal fade" id="backupPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-[#F38A8C]">Confirm Identity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="backupConfirmForm" action="{{ route('passwords.backup.confirm') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-2">Please enter your account password to continue.</p>

                    <div class="position-relative">
                        <input type="password"
                               name="password"
                               id="backupPasswordInput"
                               class="form-control pe-5"
                               placeholder="Enter your password"
                               required>

                        <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3"
                           id="toggleBackupPassword"
                           style="cursor: pointer; font-size: 18px; color: #6b7280;"></i>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Confirm Backup
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const output = document.getElementById('generatedPassword');
  const copyBtn = document.getElementById('copyPassword');
  const generateBtn = document.getElementById('generateBtn');
  const slider = document.getElementById('pwLength');
  const lengthValue = document.getElementById('pwLengthValue');
  const strengthBar = document.getElementById('pwStrengthFill');

  function updateStrength(pw) {
    let score = 0;
    if (pw.length >= 8) score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    const width = (score / 4) * 100;
    strengthBar.style.width = width + '%';
    strengthBar.className = 'h-2 transition-all ' +
      (score <= 1 ? 'bg-red-500' :
       score == 2 ? 'bg-yellow-500' :
       score == 3 ? 'bg-green-400' :
       'bg-green-600');
  }

  function generatePassword(len = 20) {
    const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-_=+[]{}";
    let pw = '';
    for (let i = 0; i < len; i++) {
      pw += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    output.value = pw;
    updateStrength(pw);
  }

  slider.addEventListener('input', () => {
    lengthValue.textContent = slider.value;
  });

  generateBtn.addEventListener('click', () => {
    generatePassword(parseInt(slider.value));
  });

  copyBtn.addEventListener('click', () => {
    if (output.value.trim() === '') return;
    navigator.clipboard.writeText(output.value);
    copyBtn.innerHTML = '<i class="bi bi-check-lg"></i>';
    setTimeout(() => (copyBtn.innerHTML = '<i class="bi bi-clipboard"></i>'), 1000);
  });
});

function openBackupModal() {
    let modal = new bootstrap.Modal(document.getElementById('backupPasswordModal'));
    modal.show();
}

document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("backupPasswordInput");
    const toggle = document.getElementById("toggleBackupPassword");

    toggle.addEventListener("click", () => {
        if (input.type === "password") {
            input.type = "text";
            toggle.classList.remove("bi-eye-slash");
            toggle.classList.add("bi-eye");
        } else {
            input.type = "password";
            toggle.classList.remove("bi-eye");
            toggle.classList.add("bi-eye-slash");
        }
    });
});
</script>