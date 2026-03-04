<!-- Password Confirm Modal -->
<div class="modal fade" id="passwordConfirmModal" tabindex="-1" aria-labelledby="passwordConfirmLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="passwordConfirmForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Your Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="entry_id" id="entry_id">
                    <input type="hidden" name="social_account_id" id="social_account_id">

                    <div class="mb-3">
                        <label for="auth_password" class="form-label">Enter your password:</label>

                        <div class="input-group">
                            <input 
                                type="password" 
                                name="auth_password" 
                                id="auth_password" 
                                class="form-control" 
                                required
                            >

                            <span class="input-group-text" style="cursor: pointer;" onclick="toggleAuthPassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>

                    <div id="modal-error" class="text-danger small"></div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Decrypt</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function toggleAuthPassword() {
    const input = document.getElementById("auth_password");
    const icon = document.getElementById("toggleIcon");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>
