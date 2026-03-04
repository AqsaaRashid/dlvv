<div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="shareForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Share Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Share Type Selection -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Share Type:</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="share_type" id="sharePublic" value="public">
                            <label class="form-check-label" for="sharePublic">Public (Team Access)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="share_type" id="sharePrivate" value="private" checked>
                            <label class="form-check-label" for="sharePrivate">Private (Email only)</label>
                        </div>
                    </div>

                    <!-- Email field (only for private) -->
                    <div class="mb-3 position-relative" id="emailField">
                        <label class="form-label">Recipient Email:</label>
                        <input type="email" name="recipient_email" id="recipient_email" class="form-control" autocomplete="email">
                        <ul id="emailSuggestions" class="list-group position-absolute w-100 mt-1" style="z-index: 1050; display: none;"></ul>
                    </div>

                    <div id="share-error" class="text-danger small"></div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="shareSubmitBtn">Send Email</button>
                </div>
            </div>
            <input type="hidden" id="triggered_by_share" value="0">
            <input type="hidden" id="share_entry_id">
<input type="hidden" id="share_title">
<input type="hidden" id="share_encrypted_password">
<input type="hidden" id="share_username">
<input type="hidden" id="share_url">
<input type="hidden" id="share_logo">
<input type="hidden" id="share_notes">
<input type="hidden" id="triggered_by_share" value="0">


        </form>
    </div>
</div>
