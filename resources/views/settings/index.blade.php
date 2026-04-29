<x-app-layout>
   <style>

/* =========================
   CLEAN MINIMAL THEME
========================= */
:root{
    --primary:#FF4B00;
    --bg:#F4F4F4;
    --card:#ffffff;
    --text:#2d2d2d;
    --muted:#777;
    --border:#eaeaea;
}

/* =========================
   BASE
========================= */
body{
    background:var(--bg);
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color:var(--text);
}

/* =========================
   CONTAINER
========================= */
.container{
    background:var(--card);
    border-radius:12px;
    padding:28px;
    border:1px solid var(--border);
}

/* =========================
   HEADER (VERY CLEAN)
========================= */
/* =========================
   HEADER (MATCH PREVIOUS PAGES)
========================= */
.gradient-header{
     background: #ffffff;
        padding: 22px 26px;
        border-radius: 16px;
        margin-bottom: 24px;
        border-left: 5px solid #FF4B00;
        box-shadow: 0 6px 18px rgba(0,0,0,0.04);
}

.gradient-header h2{
    color: var(--text);
    font-weight: 600;
    font-size: 22px;
    margin: 0;
}

.gradient-header p{
    color: var(--muted);
    font-size: 14px;
    margin-top: 4px;
}



/* =========================
   CARDS (SOFT & SIMPLE)
========================= */
.section-card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:10px;
    transition:0.2s ease;
}

.section-card:hover{
    border-color:#ddd;
}

/* =========================
   TITLES
========================= */
.section-card h3{
    font-size:16px;
    font-weight:600;
    color:var(--text);
}

/* =========================
   INPUTS (CLEAN)
========================= */
input,
select,
textarea,
.form-control,
.form-select{
    background:#fff;
    border:1px solid var(--border);
    border-radius:8px;
    padding:10px 12px;
    font-size:14px;
}

input:focus,
select:focus,
textarea:focus{
    border-color:var(--primary);
    box-shadow:none;
    outline:none;
}

/* =========================
   BUTTONS (MODERN)
========================= */
.bg-blue-600,
button.bg-blue-600{
    background:var(--primary) !important;
    border:none;
    color:#fff;
    border-radius:8px;
    font-weight:500;
    padding:8px 14px;
}

.bg-blue-600:hover{
    opacity:0.9;
}

/* Outline buttons */
.btn-outline-primary{
    border:1px solid var(--primary);
    color:var(--primary);
    border-radius:8px;
}

.btn-outline-primary:hover{
    background:var(--primary);
    color:#fff;
}

.btn-outline-secondary{
    border-radius:8px;
}

/* Danger */
.btn-danger,
.bg-red-600{
    background:var(--primary) !important;
    border:none;
    color:#fff;
}

/* =========================
   ALERT
========================= */
.alert-warning{
    background:#fff7f3;
    border:1px solid #ffe1d6;
    color:#8a3d1f;
    border-radius:8px;
}

/* =========================
   MODAL
========================= */
.modal-content{
    border-radius:12px;
    border:1px solid var(--border);
}

.modal-title{
    font-weight:600;
}

/* =========================
   CHECKBOX / TOGGLE
========================= */
.accent-blue-600{
    accent-color:var(--primary);
}

.peer:checked ~ div{
    background:var(--primary) !important;
}

/* =========================
   IMAGE
========================= */
.section-card img{
    border-radius:50%;
}

/* =========================
   TEXT COLORS FIX
========================= */
.text-blue-600,
.text-purple-600,
.text-indigo-600,
.text-pink-600,
.text-green-600,
.text-yellow-600{
    color:var(--primary) !important;
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width:768px){

    .container{
        padding:20px;
    }

    .section-card{
        padding:18px !important;
    }

    .section-card form .flex.items-center{
        flex-direction:column;
        text-align:center;
    }

    button{
        width:100%;
    }
}

/* =========================
   DARK MODE (KEEP SIMPLE)
========================= */
body.dark-mode{
    background:var(--bg);
}

body.dark-mode .container,
body.dark-mode .section-card{
    background:#fff;
    color:var(--text);
}

</style>
    <div class="container py-4" style="margin-top:-10px;">

        {{-- HEADER --}}
      <div class="gradient-header shadow-sm">
    <h2>Account Settings</h2>
    <p>Manage your profile, security, and preferences</p>
</div>

        {{-- ALERTS --}}
        @if(session('success'))
            <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-3 mb-4 text-red-700 bg-red-100 rounded">{{ session('error') }}</div>
        @endif


        {{-- ############################################################ --}}
        {{-- 🔥 ROW 1 → PROFILE + SECURITY --}}
        {{-- ############################################################ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            {{-- PROFILE SETTINGS --}}
            <div class="section-card p-6">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                    <i class="bi bi-person-circle text-blue-600"></i> Profile Settings
                </h3>

                <form action="{{ route('settings.updateProfile') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Phone Number</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $user->phone ?? '') }}"
                               placeholder="+92 300 1234567"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Timezone</label>
                        <select name="timezone" class="w-full border rounded px-3 py-2">
                            @foreach(config('countries') as $country)
                                <option value="{{ $country }}" {{ $user->timezone == $country ? 'selected' : '' }}>
                                    {{ $country }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Save Changes</button>
                </form>
            </div>


            {{-- SECURITY SETTINGS --}}
            <div class="section-card p-6">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                    <i class="bi bi-shield-lock-fill text-purple-600"></i> Security Settings
                </h3>

                <form action="{{ route('settings.updateSecurity') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-medium">Current Password</label>
                        <input type="password" name="current_password" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">New Password</label>
                        <input type="password" name="password" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
                    </div>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Update Password</button>
                </form>

                <hr class="my-4">

                <form action="{{ route('settings.requireReauth') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-secondary mt-2">
                        <i class="bi bi-shield-check me-1"></i> Require Re-Authentication
                    </button>
                </form>
            </div>

        </div>




        {{-- ############################################################ --}}
        {{-- 🔥 ROW 2 → AVATAR + DATA MANAGEMENT --}}
        {{-- ############################################################ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            {{-- PROFILE PICTURE --}}
            <div class="section-card p-6">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                    <i class="bi bi-image text-pink-600"></i> Profile Picture
                </h3>

                <form action="{{ route('settings.updateAvatar') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="flex items-center gap-4 mb-3">
                        <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}"
                             class="w-20 h-20 rounded-full border">

                        <div>
                            <input type="file" name="avatar" accept="image/*" class="text-sm">
                        </div>
                    </div>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded">Update Avatar</button>
                </form>
            </div>


            {{-- DATA MANAGEMENT --}}
            <div class="section-card p-6">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                    <i class="bi bi-database text-indigo-600"></i> Data Management
                </h3>

                <div class="d-flex flex-wrap gap-2 mb-3">

                    <button type="button" 
        class="btn btn-outline-primary"
        onclick="openExportModal('vault')">
    <i class="bi bi-download me-1"></i> Export Vault (Encrypted)
</button>


                    <button type="button"
        class="btn btn-outline-secondary"
        onclick="openExportModal('csv')">
    <i class="bi bi-filetype-csv me-1"></i> Export CSV
</button>


                    <form action="{{ route('settings.importData') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="import_file" class="form-control form-control-sm mb-2" required>
                        <button class="btn btn-outline-secondary w-100 mb-2">
                            <i class="bi bi-upload me-1"></i> Import (CSV/1P/BitW)
                        </button>
                    </form>

                    <a href="{{ route('settings.sampleCsv') }}" class="btn btn-outline-success w-100">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Download Sample CSV
                    </a>

                </div>

                <div class="alert alert-warning d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-exclamation-triangle"></i>
                    <div>Keep exports secure. Delete after use.</div>
                </div>

                <hr class="my-3">

                <h6 class="text-danger">Danger Zone</h6>

                <form method="POST" action="{{ route('settings.deleteAccount') }}">
                    @csrf
                    <button type="button" class="btn btn-outline-danger mt-2" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
    <i class="bi bi-trash me-1"></i> Delete Account
</button>





                </form>

    

            </div>

        </div>




        {{-- ############################################################ --}}
        {{-- 🔥 ROW 3 → PREFERENCES + SYSTEM NOTIFICATIONS --}}
        {{-- ############################################################ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            {{-- PREFERENCES --}}
            <div class="section-card p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="bi bi-gear-wide text-green-600"></i> Preferences
                </h3>

                {{-- DARK MODE --}}
                <div class="mb-4 flex justify-between items-center">
                    <span class="text-sm font-medium">Dark Mode</span>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="darkModeToggle" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-blue-600"></div>
                    </label>
                </div>

                {{-- NOTIFICATION PREFERENCES --}}
                <form action="{{ route('settings.updateNotifications') }}" method="POST">
                    @csrf
                    @php $prefs = $user->notification_preferences ?? []; @endphp

                    <label class="block text-sm font-medium mb-2">Notifications</label>

                    <div class="space-y-2 text-sm text-gray-700">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="email_alerts" class="accent-blue-600"
                                   {{ ($prefs['email_alerts'] ?? false) ? 'checked' : '' }}>
                            Email Alerts for Activity
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="whatsapp_alerts" class="accent-blue-600"
                                   {{ ($prefs['whatsapp_alerts'] ?? false) ? 'checked' : '' }}>
                            WhatsApp Alerts for Login
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="password_reminders" class="accent-blue-600"
                                   {{ ($prefs['password_reminders'] ?? false) ? 'checked' : '' }}>
                            Password Expiry Reminders
                        </label>
                    </div>

                    <button type="submit" class="mt-3 px-3 py-1 bg-blue-600 text-white rounded text-sm">
                        Save Preferences
                    </button>
                </form>
            </div>


            {{-- SYSTEM NOTIFICATIONS --}}
            <div class="section-card p-6">
                <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                    <i class="bi bi-bell text-yellow-600"></i> System Notifications
                </h3>

                <form action="{{ route('settings.updateSystemNotifications') }}" method="POST">
                    @csrf
                    @php $sn = $user->system_notifications ?? []; @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium">Email Frequency</label>
                            <select name="email_frequency" class="form-select">
                                <option {{ ($sn['email_frequency'] ?? '') == 'Immediate' ? 'selected':'' }}>Immediate</option>
                                <option {{ ($sn['email_frequency'] ?? '') == 'Daily' ? 'selected':'' }}>Daily</option>
                                <option {{ ($sn['email_frequency'] ?? '') == 'Weekly' ? 'selected':'' }}>Weekly</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Push Notifications</label>
                            <select name="push_notifications" class="form-select">
                                <option {{ ($sn['push_notifications'] ?? '') == 'Off' ? 'selected':'' }}>Off</option>
                                <option {{ ($sn['push_notifications'] ?? '') == 'Important only' ? 'selected':'' }}>Important only</option>
                                <option {{ ($sn['push_notifications'] ?? '') == 'All activity' ? 'selected':'' }}>All activity</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="form-check">
                            <input class="form-check-input" name="expiry_reminders" type="checkbox"
                                   {{ ($sn['expiry_reminders'] ?? false) ? 'checked':'' }}>
                            <label class="form-check-label">Password expiry reminders</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" name="breach_alerts" type="checkbox"
                                   {{ ($sn['breach_alerts'] ?? false) ? 'checked':'' }}>
                            <label class="form-check-label">Breach monitor alerts</label>
                        </div>
                    </div>

                    <button type="submit" class="mt-3 btn btn-outline-secondary">
                        Test Notification
                    </button>
                </form>
            </div>

        </div>




        {{-- ############################################################ --}}
        {{-- 🔥 ROW 4 → ACTIVE SESSIONS (FULL WIDTH) --}}
        {{-- ############################################################ --}}
        <div class="section-card p-6 mb-8">
            <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                <i class="bi bi-laptop text-indigo-600"></i> Active Sessions
            </h3>

            @if($sessions->isEmpty())
                <p class="text-sm text-gray-500">No active sessions found.</p>
            @else
                <ul class="space-y-3 text-sm text-gray-700">
                    @foreach($sessions as $session)
                        <li class="flex justify-between items-center border-b pb-2">
                            <div>
                                <div>
                                    <i class="{{ $session->is_current ? 'bi bi-laptop text-blue-600' : 'bi bi-phone text-gray-500' }} me-2"></i>
                                    {{ $session->agent ?? 'Unknown Device' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    IP: {{ $session->ip ?? 'N/A' }} — Last active {{ $session->last_active }}
                                </div>
                            </div>
                            @if($session->is_current)
                                <span class="text-xs text-green-600 font-semibold">(Current)</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('settings.logoutOtherDevices') }}" class="mt-3">
                @csrf
                <label class="block text-sm text-gray-600 mb-1">Enter your password to confirm:</label>
                <input type="password" name="password" class="border rounded px-3 py-2 w-full" required>
                <button type="submit" class="mt-2 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Logout Other Devices
                </button>
            </form>
        </div>

    </div>



                <!-- FIRST CONFIRMATION MODAL -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title text-danger">Confirm Account Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>This action is <strong>irreversible</strong>. Your vault, passwords, and all data will be deleted permanently.</p>
                <p class="mt-2 fw-semibold">Are you sure you want to continue?</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                <!-- Open second confirm modal -->
                <button type="button" class="btn btn-danger" data-bs-target="#confirmDeleteFinal" data-bs-toggle="modal">
                    Yes, Continue
                </button>
            </div>

        </div>
    </div>
</div>

<!-- 2 -->
 <!-- FINAL CONFIRMATION MODAL -->
<div class="modal fade" id="confirmDeleteFinal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title text-danger">Final Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p class="mb-2">To confirm, please type <strong>DELETE</strong> below:</p>

                <input type="text" id="deleteConfirmInput" class="form-control" placeholder="Type DELETE to confirm">

                <small class="text-muted">This cannot be undone once completed.</small>
            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                <form method="POST" action="{{ route('settings.deleteAccount') }}">
                    @csrf
                    <button type="submit" id="finalDeleteBtn" class="btn btn-danger" disabled>
                        Permanently Delete Account
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>

@include('settings.partials.export-password-modal')


    {{-- DARK MODE SCRIPT --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const toggle = document.querySelector("#darkModeToggle");
            const body = document.body;

            if (localStorage.getItem("theme") === "dark") {
                body.classList.add("dark-mode");
                toggle.checked = true;
            }

            toggle.addEventListener("change", function () {
                if (this.checked) {
                    body.classList.add("dark-mode");
                    localStorage.setItem("theme", "dark");
                } else {
                    body.classList.remove("dark-mode");
                    localStorage.setItem("theme", "light");
                }
            });
        });

    const input = document.querySelector("#deleteConfirmInput");
    const btn = document.querySelector("#finalDeleteBtn");

    input.addEventListener("keyup", function () {
        btn.disabled = (input.value !== "DELETE");
    });

function openExportModal(type) {
    document.getElementById('exportActionType').value = type;

    // Set form action dynamically
    let form = document.getElementById('exportConfirmForm');

    if (type === 'vault') {
        form.action = "{{ route('settings.exportVaultConfirm') }}";
    } 
    else if (type === 'csv') {
        form.action = "{{ route('settings.exportCsvConfirm') }}";
    }

    // Show modal
    let modal = new bootstrap.Modal(document.getElementById('exportPasswordModal'));
    modal.show();
}


    </script>

</x-app-layout>
