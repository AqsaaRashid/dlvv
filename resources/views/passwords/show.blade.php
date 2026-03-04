@php
use Illuminate\Support\Facades\Crypt;
@endphp

<x-app-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Password Entry: {{ $entry->title }}</h2>

        {{-- Main Password Section --}}
        <div class="card mb-4">
            <div class="card-body">
                <p><strong>Username:</strong> {{ $entry->username ?? '-' }}</p>
                <p><strong>URL:</strong> 
                    @if($entry->url)
                        <a href="{{ $entry->url }}" target="_blank">{{ $entry->url }}</a>
                    @else
                        -
                    @endif
                </p>
                <p><strong>Notes:</strong> {{ $entry->notes ?? '-' }}</p>
                <p>
                    <strong>Password:</strong> 
                    <span id="main-password">••••••••</span>
                    <button class="btn btn-sm btn-primary ms-2"onclick="openDecryptModal({{ $entry->id }}, 'main')">View</button>
                </p>
            </div>
        </div>

        {{-- Social Accounts Section --}}
        @if($entry->socialAccounts && $entry->socialAccounts->count())
            <h4 class="mb-3">Social Accounts</h4>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Platform</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>URL</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entry->socialAccounts as $sa)
                            <tr>
                                <td>{{ $sa->platform ?? '-' }}</td>
                                <td>{{ $sa->username ?? '-' }}</td>
                                <td>
                                    <span id="social-pass-{{ $sa->id }}">••••••••</span>
                                    <button class="btn btn-sm btn-primary ms-2"onclick="openDecryptModal({{ $sa->id }}, 'social')">View</button>
                                </td>
                                <td>
                                    @if($sa->url)
                                        <a href="{{ $sa->url }}" target="_blank">{{ $sa->url }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $sa->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Re-authentication Modal --}}
    <div class="modal fade" id="decryptModal" tabindex="-1" aria-labelledby="decryptModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="decryptForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="decryptModalLabel">Re-authenticate</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="decrypt-id">
                        <input type="hidden" id="decrypt-type">
                        <div class="mb-3">
                            <label>Enter your password to view:</label>
                            <input type="password" name="auth_password" class="form-control" required>
                        </div>
                        <div id="decrypt-error" class="text-danger small d-none"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Verify & View</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

{{-- Scripts --}}
<script>
    let decryptModal = new bootstrap.Modal(document.getElementById('decryptModal'));

    function openDecryptModal(id, type) {
        document.getElementById('decrypt-id').value = id;
        document.getElementById('decrypt-type').value = type;
        document.getElementById('decrypt-error').classList.add('d-none');
        document.getElementById('decryptForm').reset();
        decryptModal.show();
    }

    document.getElementById('decryptForm').addEventListener('submit', function(e) {
        e.preventDefault();

        let id = document.getElementById('decrypt-id').value;
        let type = document.getElementById('decrypt-type').value;
        let formData = new FormData(this);

        let url = type === 'main' 
            ? "{{ route('passwords.decrypt') }}" 
            : "{{ route('passwords.social.decrypt') }}"; // ✅ fixed here

        if (type === 'main') {
            formData.append('entry_id', id);
        } else {
            formData.append('account_id', id);
        }

        fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (type === 'main') {
                    document.getElementById('main-password').innerText = data.password;
                } else {
                    document.getElementById('social-pass-' + id).innerText = data.password;
                }
                decryptModal.hide();
            } else {
                let errBox = document.getElementById('decrypt-error');
                errBox.innerText = data.message || 'Error';
                errBox.classList.remove('d-none');
            }
        })
        .catch(() => {
            alert('Something went wrong.');
        });
    });
</script>
<style>
    /* =========================================
   PASSWORD DETAILS – RESPONSIVE FIX
   ========================================= */

/* ---------- Tablets & below ---------- */
@media (max-width: 991px) {

    .container {
        padding: 20px;
    }

    .card-body p {
        font-size: 14px;
    }
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {

    /* Page heading */
    h2 {
        font-size: 1.25rem;
        line-height: 1.3;
    }

    h4 {
        font-size: 1.1rem;
    }

    /* Card spacing */
    .card {
        margin-bottom: 16px;
    }

    .card-body {
        padding: 16px;
    }

    /* Password + button stack */
    .card-body p strong + span,
    .card-body p span {
        display: block;
        margin-bottom: 6px;
    }

    .card-body .btn {
        margin-left: 0 !important;
        margin-top: 6px;
    }

    /* Table responsiveness */
    table {
        font-size: 13px;
    }

    table th,
    table td {
        white-space: nowrap;
    }

    /* Allow horizontal scroll smoothly */
    .table-responsive {
        border-radius: 8px;
    }
}

/* ---------- Very small phones ---------- */
@media (max-width: 375px) {

    .card-body p {
        font-size: 13px;
    }

    h2 {
        font-size: 1.1rem;
    }

    .btn {
        font-size: 13px;
        padding: 5px 10px;
    }
}

/* ---------- Modal fix ---------- */
@media (max-width: 576px) {

    .modal-dialog {
        margin: 1rem;
    }

    .modal-content {
        border-radius: 10px;
    }
}

:root{
  --theme:#F38A8C;
  --theme-hover:#C96B6D;
  --theme-soft:#FDEDEE;
  --theme-border:rgba(243,138,140,.25);
}

/* Page background */
body{
  background:#f9fafc !important;
}

/* Container */
.container{
  background:#ffffff !important;
  border-radius:14px !important;
  border:1px solid var(--theme-border) !important;
  box-shadow:0 12px 30px rgba(0,0,0,.05) !important;
  padding:30px !important;
}

/* Heading */
h2{
  color:#842029 !important;
  font-weight:600 !important;
}

/* Main Card */
.card{
  border-radius:14px !important;
  border:1px solid var(--theme-border) !important;
  box-shadow:0 10px 25px rgba(0,0,0,.04) !important;
}

/* Strong labels */
.card-body strong{
  color:#842029 !important;
}

/* Links */
a{
  color:var(--theme) !important;
}
a:hover{
  color:var(--theme-hover) !important;
}

/* Buttons */
.btn-primary{
  background:var(--theme) !important;
  border-color:var(--theme) !important;
  box-shadow:0 6px 14px rgba(243,138,140,.25) !important;
}
.btn-primary:hover{
  background:var(--theme-hover) !important;
  border-color:var(--theme-hover) !important;
}

/* Table */
.table{
  border-radius:12px !important;
  overflow:hidden !important;
}

.table thead{
  background:var(--theme-soft) !important;
}

.table th{
  color:#842029 !important;
  font-weight:600 !important;
}

.table td{
  vertical-align:middle !important;
}

/* Modal */
.modal-content{
  border-radius:16px !important;
  border:1px solid var(--theme-border) !important;
  box-shadow:0 20px 50px rgba(0,0,0,.15) !important;
}

.modal-header{
  border-bottom:1px solid var(--theme-border) !important;
}

.modal-title{
  color:#842029 !important;
  font-weight:600 !important;
}

.modal-footer{
  border-top:1px solid var(--theme-border) !important;
}

/* Modal input */
.modal .form-control{
  border-radius:10px !important;
  border:1px solid #e5e7eb !important;
}

.modal .form-control:focus{
  border-color:var(--theme) !important;
  box-shadow:0 0 0 3px rgba(243,138,140,.25) !important;
}

/* Error text */
#decrypt-error{
  font-weight:500 !important;
}

/* Smooth hover lift for card */
.card:hover{
  transform:translateY(-4px);
  transition:.25s ease;
}

/* Responsive polish */
@media(max-width:767px){
  .container{
    padding:20px !important;
  }
}

</style>