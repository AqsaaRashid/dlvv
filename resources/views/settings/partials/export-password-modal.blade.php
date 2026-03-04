<div class="modal fade" id="exportPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold text-blue-700">Confirm Identity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="exportConfirmForm" method="POST">
                @csrf

                <div class="modal-body">
                    <p class="mb-2">Please enter your account password to continue.</p>

                    <!-- Password Input With Eye Icon -->
                    <div class="input-group">
                        <input 
                            type="password" 
                            name="password" 
                            id="exportPasswordInput"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >

                        <button class="btn btn-outline-secondary" 
                                type="button" 
                                id="toggleExportPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    <input type="hidden" name="action_type" id="exportActionType">

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Confirm & Continue
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<script>
    document.getElementById("toggleExportPassword").addEventListener("click", function () {
    let input = document.getElementById("exportPasswordInput");
    let icon = this.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
});

</script>