<script>
function initPasswordScripts() {
    // Show password confirm modal
    window.showPasswordEntryModal = function(entryId) {
        document.getElementById('entry_id').value = entryId;
        document.getElementById('modal-error').textContent = '';
        const modal = new bootstrap.Modal(document.getElementById('passwordConfirmModal'));
        modal.show();
    };

    // Handle decryption
    document.getElementById('passwordConfirmForm').onsubmit = function(e) {
        e.preventDefault();
        const form = e.target;

        const entryId = form.entry_id.value;
        const socialId = document.getElementById('social_account_id').value;
        const payload = { auth_password: form.auth_password.value };

        let url = '';
        if (socialId) {
            url = "{{ route('passwords.social.decrypt') }}";
            payload.account_id = socialId;
        } else {
            url = "{{ route('passwords.decrypt') }}";
            payload.entry_id = entryId;
        }

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const password = data.password;

                if (socialId) {
                    document.getElementById('masked-social-' + socialId).textContent = password;
                } else {
                    document.getElementById('masked-password-' + entryId).textContent = password;
                    sessionStorage.setItem("decrypted_password_" + entryId, password);

                    if (document.getElementById('triggered_by_share').value == "1" && window._shareData) {
                        showShareModal(
                            window._shareData.id,
                            window._shareData.title,
                            password,
                            window._shareData.username,
                            window._shareData.url,
                            window._shareData.logo,
                            JSON.parse(window._shareData.notes)
                        );
                    }
                    document.getElementById('triggered_by_share').value = 0;
                }

                bootstrap.Modal.getInstance(document.getElementById('passwordConfirmModal')).hide();
                form.reset();
                document.getElementById('social_account_id').value = '';
            } else {
                document.getElementById('modal-error').textContent = data.message;
            }
        })
        .catch(() => {
            document.getElementById('modal-error').textContent = 'Something went wrong.';
        });
    };

    // Handle Share Button Click
    window.handleShareClick = function(button) {
        const id = button.dataset.id;
        document.getElementById('triggered_by_share').value = 1;
        window._shareData = {
            id: button.dataset.id,
            title: button.dataset.title,
            username: button.dataset.username,
            url: button.dataset.url,
            logo: button.dataset.logo,
            notes: button.dataset.notes
        };
        showPasswordEntryModal(id);
    };

    // Show share modal
    window.showShareModal = function(id, title, password, username, url, logo, notes) {
        document.getElementById('share_entry_id').value = id;
        document.getElementById('share_title').value = title;
        document.getElementById('share_encrypted_password').value = password;
        document.getElementById('share_username').value = username;
        document.getElementById('share_url').value = url;
        document.getElementById('share_logo').value = logo;
        document.getElementById('share_notes').value = notes;
        document.getElementById('share-error').textContent = '';
        new bootstrap.Modal(document.getElementById('shareModal')).show();
    };

    // Toggle email field based on share type
    document.querySelectorAll('input[name="share_type"]').forEach(el => {
        el.onchange = () => {
            const isPrivate = document.getElementById('sharePrivate').checked;
            document.getElementById('emailField').style.display = isPrivate ? 'block' : 'none';
            document.getElementById('shareSubmitBtn').textContent = isPrivate ? 'Send Email' : 'Publish';
        };
    });

    // Handle share form submission
    document.getElementById('shareForm').onsubmit = function(e) {
        e.preventDefault();
        const shareType = document.querySelector('input[name="share_type"]:checked').value;

        if (shareType === 'public') {
            fetch("{{ route('passwords.share.public') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    entry_id: document.getElementById('share_entry_id').value
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('shareModal')).hide();
                    alert('Password published to all team members successfully!');
                } else {
                    document.getElementById('share-error').textContent = data.message;
                }
            })
            .catch(() => {
                document.getElementById('share-error').textContent = 'Something went wrong.';
            });
        } else {
            const email = e.target.recipient_email.value;
            fetch("{{ route('passwords.share') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    entry_id: document.getElementById('share_entry_id').value,
                    title: document.getElementById('share_title').value,
                    password: document.getElementById('share_encrypted_password').value,
                    username: document.getElementById('share_username').value,
                    url: document.getElementById('share_url').value,
                    notes: document.getElementById('share_notes').value,
                    recipient_email: email
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('shareModal')).hide();
                    alert('Email sent successfully!');
                } else {
                    document.getElementById('share-error').textContent = data.message;
                }
            })
            .catch(() => {
                document.getElementById('share-error').textContent = 'Something went wrong.';
            });
        }
    };

    // Email suggestions
    const recipientInput = document.getElementById('recipient_email');
    const suggestionBox = document.getElementById('emailSuggestions');

    if (recipientInput) {
        recipientInput.addEventListener('input', function() {
            const query = this.value;
            if (query.length < 2) { suggestionBox.style.display = 'none'; return; }

            fetch(`/email-suggestions?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    suggestionBox.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(email => {
                            const li = document.createElement('li');
                            li.classList.add('list-group-item', 'list-group-item-action');
                            li.textContent = email;
                            li.onclick = () => {
                                recipientInput.value = email;
                                suggestionBox.style.display = 'none';
                            };
                            suggestionBox.appendChild(li);
                        });
                        suggestionBox.style.display = 'block';
                    } else {
                        suggestionBox.style.display = 'none';
                    }
                })
                .catch(() => { suggestionBox.style.display = 'none'; });
        });

        document.addEventListener('click', function(event) {
            if (!recipientInput.contains(event.target) && !suggestionBox.contains(event.target)) {
                suggestionBox.style.display = 'none';
            }
        });
    }
}

// --- Initialize on load ---
document.addEventListener('DOMContentLoaded', initPasswordScripts);

// --- Re-initialize after AJAX table reload (used by frontable page) ---
$(document).on('ajaxComplete', function() {
    initPasswordScripts();
});

// --- Existing extra search + social modal logic (unchanged) ---
$(document).ready(function () {
    $('#search-box').on('keyup', function () {
        let query = $(this).val();
        if (query.length > 1) {
            $.ajax({
                url: "{{ route('passwords.suggestions') }}",
                type: "GET",
                data: { query: query },
                success: function (data) {
                    let suggestionBox = $('#suggestions-box');
                    suggestionBox.empty();
                    if (data.length > 0) {
                        data.forEach(function (item) {
                            suggestionBox.append('<a href="#" class="list-group-item list-group-item-action suggestion-item">' + item + '</a>');
                        });
                    } else {
                        suggestionBox.append('<div class="list-group-item">No matches found</div>');
                    }
                }
            });
        } else { $('#suggestions-box').empty(); }
    });

    $(document).on('click', '.suggestion-item', function (e) {
        e.preventDefault();
        $('#search-box').val($(this).text());
        $('#suggestions-box').empty();
    });
});

window.showSocialPasswordModal = function(entryId, socialAccountId) {
    document.getElementById('entry_id').value = entryId;
    document.getElementById('social_account_id').value = socialAccountId;
    document.getElementById('modal-error').textContent = '';
    const modal = new bootstrap.Modal(document.getElementById('passwordConfirmModal'));
    modal.show();
};
</script>
