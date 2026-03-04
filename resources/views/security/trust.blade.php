<x-app-layout>
    <style>
        .trust-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        }

        .trust-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .trust-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 30px;
        }

        .trust-section {
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .trust-section:last-child {
            border-bottom: none;
        }

        .trust-section h3 {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .trust-section p {
            color: #475569;
            font-size: 12px;
            line-height: 1.55;
        }
    </style>

    <div class="container my-5 trust-container" style="margin-top:-20px !important;">

        <h2 class="trust-title">Security & Trust</h2>
        <p class="trust-subtitle">
            A detailed overview of the security architecture that protects your stored passwords and sensitive data.
        </p>

        {{-- Section 1 --}}
        <div class="trust-section">
            <h3>End-to-End Encryption</h3>
            <p>
                All passwords are encrypted using AES-256 industry-standard encryption before storing in the database.
                Only you can decrypt your passwords through your authenticated session. Raw passwords are never stored,
                logged, or transmitted in plain text.
            </p>
        </div>

        {{-- Section 2 --}}
        <div class="trust-section">
            <h3>Role-Based Access Control</h3>
            <p>
                Your data is protected with permission-based access. Admin, Editor, and Viewer roles are strictly enforced.
                No user can access another user’s entries unless explicitly shared.
            </p>
        </div>

        {{-- Section 3 --}}
        <div class="trust-section">
            <h3>Re-Authentication for Sensitive Actions</h3>
            <p>
                Passwords are only decrypted after the user re-enters their account password. This prevents unauthorized
                access even if a session is active.
            </p>
        </div>

        {{-- Section 4 --}}
        <div class="trust-section">
            <h3>Password Strength & Expiry Monitoring</h3>
            <p>
                Weak, reused, or outdated passwords are automatically flagged. Reset schedules ensure passwords are rotated
                every 30 days when enabled, promoting better security hygiene.
            </p>
        </div>

        {{-- Section 5 --}}
        <div class="trust-section">
            <h3>Detailed Activity Logging</h3>
            <p>
                Every action — including viewing, creating, updating, sharing, and deleting — is logged with timestamps,
                user information, and IP details. This ensures full auditability and transparency.
            </p>
        </div>

        {{-- Section 6 --}}
        <div class="trust-section">
            <h3>Secure Sharing Architecture</h3>
            <p>
                Shared passwords are delivered through signed, time-limited URLs that automatically expire. This prevents
                permanent exposure of credentials and eliminates unauthorized link usage.
            </p>
        </div>

        {{-- Section 7 --}}
        <div class="trust-section">
            <h3>Data Recovery & Backup Protection</h3>
            <p>
                Accidentally deleted entries can be safely restored from the internal trash bin. Full encrypted backups
                can also be exported securely for offline storage.
            </p>
        </div>

        {{-- Section 8 --}}
        <div class="trust-section">
            <h3>Zero-Knowledge Architecture</h3>
            <p>
                The system is designed so that administrators and database operators cannot view user passwords. Decryption
                keys remain tied to the user session and are never stored server-side.
            </p>
        </div>

        {{-- Section 9 --}}
        <div class="trust-section">
            <h3>Laravel Security Framework</h3>
            <p>
                Built on Laravel Breeze authentication, protected by CSRF tokens, hashed authentication credentials,
                rate-limiting, session hardening, and modern framework-level safeguards.
            </p>
        </div>

        {{-- Section 10 --}}
        <div class="trust-section">
            <h3>Why You Can Trust This System</h3>
            <p>
                • Passwords are encrypted with modern cryptographic standards.<br>
                • No unencrypted data is stored or exposed at any stage.<br>
                • Users maintain exclusive control over their credentials.<br>
                • All security-sensitive actions require explicit verification.<br>
                • Designed with a privacy-first, zero-trust security model.
            </p>
        </div>

    </div>
</x-app-layout>
