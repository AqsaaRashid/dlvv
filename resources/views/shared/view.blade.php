<x-app-layout>
    <div class="container py-5">
        <h3 class="mb-4">Shared Password</h3>
        <p>This password entry has been shared with you. Please enter your account password to view it:</p>

        <form id="decryptForm">
            @csrf
            <input type="hidden" name="token" value="{{ $share->token }}">
            <div class="mb-3">
                <label>Enter your password:</label>
                <input type="password" name="auth_password" class="form-control" required>
            </div>
            <div id="decrypt-error" class="text-danger small"></div>
            <button type="submit" class="btn btn-primary">View Password</button>
        </form>

        <div id="entryDetails" class="mt-4 d-none">
            <h5>Title: <span id="entryTitle"></span></h5>
            <p><strong>Username:</strong> <span id="entryUsername"></span></p>
            <p><strong>Password:</strong> <span id="entryPassword"></span></p>
            <p><strong>URL:</strong> <a href="#" id="entryUrl" target="_blank"></a></p>
            <p><strong>Notes:</strong> <span id="entryNotes"></span></p>
        </div>
    </div>

    <script>
        document.getElementById('decryptForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = e.target;
            const token = form.token.value;
            const password = form.auth_password.value;

            fetch("{{ route('shared.password.decrypt') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ token, auth_password: password })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('entryTitle').textContent = data.data.title;
                    document.getElementById('entryUsername').textContent = data.data.username;
                    document.getElementById('entryPassword').textContent = data.data.password;
                    document.getElementById('entryUrl').textContent = data.data.url;
                    document.getElementById('entryUrl').href = data.data.url;
                    document.getElementById('entryNotes').textContent = data.data.notes;
                    document.getElementById('entryDetails').classList.remove('d-none');
                } else {
                    document.getElementById('decrypt-error').textContent = data.message;
                }
            });
        });
    </script>
</x-app-layout>
