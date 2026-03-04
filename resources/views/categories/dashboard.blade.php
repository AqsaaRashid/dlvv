<style>
    /* ==========================================
   FULL RESPONSIVE FIX (CSS ONLY)
   NO HTML CHANGES
   ========================================== */

/* ---------- Tablets & Mobile ---------- */
@media (max-width: 1024px) {

    /* Stack main layout vertically */
    .flex.gap-6.items-stretch {
        flex-direction: column !important;
        gap: 20px !important;
    }

    /* Left section full width */
    .flex-1 {
        width: 100% !important;
    }

    /* Right panel becomes normal block */
    .w-\[320px\] {
        width: 100% !important;
        max-width: 100% !important;
    }

    /* Remove height lock */
    .h-full {
        height: auto !important;
    }
}

/* ---------- Mobile ---------- */
@media (max-width: 640px) {

    /* Category cards single column */
    .grid.grid-cols-1.sm\:grid-cols-2 {
        grid-template-columns: 1fr !important;
    }

    /* Reduce padding everywhere */
    .category-card {
        padding: 14px !important;
    }

    /* Top buttons stack nicely */
    .top-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }

    .top-bar a {
        width: 100% !important;
        text-align: center;
    }

    /* Generator & security cards spacing */
    .bg-\[\#F3F8FF\],
    .bg-\[\#F6F9FF\] {
        padding: 16px !important;
    }

    /* Text scaling */
    h3 {
        font-size: 15px !important;
    }

    p, span {
        font-size: 13px !important;
    }
}

/* ---------- Very small phones ---------- */
@media (max-width: 375px) {

    .category-text h6 {
        font-size: 14px;
    }

    .category-text p {
        font-size: 12px;
    }

    .category-actions i {
        font-size: 14px;
    }
}
    body {
        background-color: #fff; /* same as screenshot */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2c3e50;
        margin: 0;
    }
    /* General icon style */
.category-actions i {
    color: #6b7280; /* gray-500 by default */
    transition: all 0.2s ease-in-out;
    cursor: pointer;
}

.category-actions i:hover {
    transform: scale(1.2);
}

/* Subtle hover colors */
.view-icon i:hover {
    color: #2563eb; /* blue-600 */
}
.edit-icon i:hover {
    color: #059669; /* green-600 */
}
.delete-icon i:hover {
    color: #dc2626; /* red-600 */
}




    .fw-bold {
        color: #1b2a4e;
        font-size: 1.6rem;
        font-weight: 700;
        margin-left: -20px; /* left shift heading */
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .category-card {
        border-radius: 8px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
    }

    .category-card:hover {
        transform: translateY(-3px);
    }

    .category-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .category-text h6 {
        font-size: 1rem;
        font-weight: 600;
        color: #111827;
        margin-bottom: 6px;
    }

    .category-text p {
        font-size: 0.85rem;
        color: #4b5563;
        margin: 0;
    }

    .category-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .category-actions a,
    .category-actions button {
        border: none;
        background: transparent;
        font-size: 16px;
        color: #4b5563;
        cursor: pointer;
        transition: all 0.2s;
    }

    .category-actions a:hover,
    .category-actions button:hover {
        color: #2563eb;
    }

    .category-actions .text-danger:hover {
        color: #dc2626 !important;
    }

   .top-bar {
    display: flex;
    justify-content: flex-start; 
    align-items: center;
    margin-bottom: 20px;
    gap: 10px; /* small gap if needed */
}

    .equal-box {
    height: 100%;
    display: flex;
    flex-direction: column;
}


   .btn-primary {
    background-color: #F38A8C;
    color: #fff;
    border-radius: 6px;
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s;
    text-decoration: none;
}

.btn-primary:hover {
    background-color: #C96B6D;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(243,138,140,0.35);
}

    /* Light pastel background colors like screenshot */
    .bg-blue { background-color: #f3f7fb; }
    .bg-pink { background-color: #fdf2f2; }
    .bg-purple { background-color: #f8f5ff; }
    .bg-yellow { background-color: #fefcf5; }
    .bg-green { background-color: #f6fdf6; }
    /* ==============================
   SECURITY OVERVIEW – MOBILE FIX
   ============================== */
@media (max-width: 640px) {

    /* Stack rows vertically */
    .bg-\[\#F6F9FF\] .flex.items-center.justify-between {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px;
    }

    /* Right side (date + button) */
    .bg-\[\#F6F9FF\] .flex.items-center.gap-4 {
        width: 100%;
        justify-content: space-between;
    }

    /* Backup button full width */
    .bg-\[\#F6F9FF\] button {
        width: 100%;
        text-align: center;
    }

    /* Reduce date text size slightly */
    .bg-\[\#F6F9FF\] span {
        font-size: 12px;
    }
}
.modal-header h5{
    margin-left:10px;
}
</style>

<div class="px-0 py-0">

<div class="flex gap-6 items-stretch h-full">

        <!-- ================= LEFT SIDE (Categories) ================= -->
        <div class="flex-1">

<div class="top-bar flex items-center justify-start mb-3">

    <a href="{{ route('passwords.create') }}" class="btn-primary" style="width:180px;">
        <i class="bi bi-plus-circle me-1"></i> Add New Password
    </a>

    <a href="{{ route('categories.create') }}" class="btn-primary" style="width:180px; margin-left: 4px; ">
        <i class="bi bi-plus-circle me-1"></i> Add New Category
    </a>

</div>


            @if(session('success'))
                <div class="alert-success">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <!-- GRID (Reduced Width Cards) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">

{{-- @php $categories = $categories->take(4); @endphp --}}
       


  @forelse($categories as $index => $category)                    <div class="category-card 
                        @if($loop->index % 5 == 0) bg-blue 
                        @elseif($loop->index % 5 == 1) bg-pink
                        @elseif($loop->index % 5 == 2) bg-purple
                        @elseif($loop->index % 5 == 3) bg-yellow
                        @else bg-green @endif
                        rounded-xl shadow-sm flex items-center justify-between p-4">

                        <div class="flex items-center gap-3">
                            <i class="{{ $category->icon ?? 'bi bi-folder' }}"></i>

                            <div>
                                <h6 class="font-semibold text-gray-800">{{ $category->name }}</h6>
                                <p class="text-xs text-gray-500">{{ $category->description }}</p>
                            </div>
                        </div>

                        <div class="category-actions flex items-center gap-2">
    <a href="{{ route('categories.show', $category->id) }}">
        <i class="bi bi-eye-fill"></i>
    </a>

    @if(!$category->is_default)
        <a href="{{ route('categories.edit', $category->id) }}">
            <i class="bi bi-pencil-fill"></i>
        </a>
        <form method="POST" action="{{ route('categories.destroy', $category->id) }}">
            @csrf @method('DELETE')
            <button type="submit"><i class="bi bi-trash3-fill text-danger"></i></button>
        </form>
    @endif
</div>

                    </div>

                @empty
                    <p class="text-gray-500 col-span-2 text-center">No categories found.</p>
                @endforelse
            </div>
                        
            @include('passwords.dashboard')


        </div>
                    


        <!-- ================= RIGHT SIDE (Password Generator) ================= -->
<!-- ================= RIGHT SIDE (Password Generator + Security Overview) ================= -->
<div class="w-[320px] h-full flex flex-col">

    <!-- Password Generator -->
    <div class="bg-[#FDEDEE] rounded-2xl shadow-sm p-6">
        <h3 class="text-[17px] font-semibold text-slate-900 mb-4">Quick Password Generator</h3>

        <!-- Password Preview -->
        <div class="mb-3">
            <label class="block text-sm font-medium text-slate-700 mb-1">Generated Password</label>
            <div class="flex items-center">
                <input id="generatedPassword" readonly
                       class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg bg-white text-sm" />

                <button id="copyPassword"
                        class="px-3 py-2 bg-[#F38A8C] text-white rounded-r-lg hover:bg-[#C96B6D] transition">
                    <i class="bi bi-clipboard"></i>
                </button>
            </div>
        </div>

        <!-- Length Slider -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">
                Length: <span id="pwLengthValue" class="font-semibold">12</span>
            </label>
            <input type="range" id="pwLength" min="6" max="32" value="12" class="w-full accent-[#F38A8C]">
        </div>

        <!-- Strength Indicator -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Strength</label>
            <div class="h-2 w-full bg-gray-200 rounded-full">
                <div id="pwStrengthFill" class="h-2 bg-green-500 w-0 transition-all"></div>
            </div>
        </div>

        <!-- Generate Button -->
        <button id="generateBtn"
                class="w-full px-5 py-2 xl bg-[#F38A8C] text-white font-medium hover:bg-[#C96B6D] transition"style="border-radius:8px;">
            Generate Password
        </button>
    </div>



    <!-- 🔥 SECURITY OVERVIEW SECTION (Same width, placed below) -->
    <div class="bg-[#FDEDEE] rounded-2xl shadow-sm mt-4 p-6 border border-slate-200/40">

        <div class="flex items-center gap-3 mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                 class="stroke-[#F38A8C] opacity-90" fill="none" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>

            <h3 class="text-[16px] font-semibold text-slate-900 tracking-tight">
                Security Overview
            </h3>
        </div>

        <div class="space-y-6">

            <!-- Last Backup -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                         class="stroke-[#E7B80A]" fill="none" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <ellipse cx="12" cy="5" rx="9" ry="3"/>
                        <path d="M3 5v6c0 1.7 4 3 9 3s9-1.3 9-3V5"/>
                        <path d="M3 11v6c0 1.7 4 3 9 3s9-1.3 9-3v-6"/>
                    </svg>

                    <span class="text-[14px] text-slate-700">Last Backup</span>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-slate-700 text-[13px]">
                        {{ auth()->user()->last_backup_at ? auth()->user()->last_backup_at->format('M d, h:i A') : 'Never' }}
                    </span>

                   <button type="button"
    onclick="openBackupModal()"
    class="px-4 py-1.5 rounded-lg bg-[#F38A8C] text-white text-[13px] shadow-sm hover:bg-[#C96B6D] transition">
    Backup
</button>

                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-slate-300/40 my-6"></div>

        <!-- Weak Passwords -->
        <div class="flex items-center justify-between">
            <span class="text-[14px] text-slate-700">Weak Passwords Found</span>

            <a href="{{ route('passwords.weak') }}"
               class="px-4 py-1.5 rounded-lg bg-[#F38A8C] text-white text-[13px] shadow-sm hover:bg-[#C96B6D] transition">
                Update
            </a>
        </div>
    </div>

</div>
</div>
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

  function generatePassword(len = 12) {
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
// 🔥 Toggle backup password visibility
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
