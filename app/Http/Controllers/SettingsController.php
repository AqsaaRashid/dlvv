<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Notifications\SystemNotification;
use App\Notifications\VaultBackupNotification;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\ActivityLog;
use App\Notifications\RateLimitSecurityNotification;
class SettingsController extends Controller
{

private function checkSensitiveRateLimit(string $action, Request $request, int $maxAttempts = 5, int $decaySeconds = 300)
{
    $user = Auth::user();

    $key = 'sensitive-action:' . $action . ':' . $user->id . ':' . $request->ip();

    if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => "Rate limit blocked: {$action}",
            'ip_address' => $request->ip(),
        ]);

        $user->notify(new RateLimitSecurityNotification($action, $request->ip()));

        return true;
    }

    return false;
}

private function hitSensitiveRateLimit(string $action, Request $request, int $decaySeconds = 300): void
{
    $user = Auth::user();

    $key = 'sensitive-action:' . $action . ':' . $user->id . ':' . $request->ip();

    RateLimiter::hit($key, $decaySeconds);
}

private function clearSensitiveRateLimit(string $action, Request $request): void
{
    $user = Auth::user();

    $key = 'sensitive-action:' . $action . ':' . $user->id . ':' . $request->ip();

    RateLimiter::clear($key);
}

    public function requireReauth()
{
    // Force user to re-login by clearing session timestamp
    session()->forget ('auth.password_confirmed_at');

    return back()->with('success', 'Re-authentication is now required.');
}

    public function index()
    {
        $user = Auth::user();

        // Active sessions (dummy example - replace with real logs if needed)
        $sessions = collect([
            (object)[
                'is_current' => true,
                'agent' => request()->header('User-Agent'),
                'ip' => request()->ip(),
                'last_active' => 'Just now'
            ]
        ]);

        return view('settings.index', compact('user', 'sessions'));
    }


    /* 1️⃣ UPDATE PROFILE */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2',
            'email' => 'required|email',
        ]);

        Auth::user()->update($request->only('name', 'email', 'phone', 'timezone'));

        return back()->with('success', 'Profile updated successfully.');
    }


    /* 2️⃣ UPDATE PASSWORD */
    public function updateSecurity(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);
         $user = auth()->user();
    $user->notify(new SystemNotification("Your password has been changed successfully."));

        return back()->with('success', 'Password updated successfully.');
    }


    /* 3️⃣ UPDATE AVATAR */
     public function updateAvatar(Request $request)
    {
        $request->validate(['avatar' => 'nullable|image|max:2048']);

        $user = Auth::user();

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
            $user->save();
        }

        return back()->with('success', 'Profile picture updated successfully!');
    }

    /* 4️⃣ UPDATE NOTIFICATIONS */
    public function updateNotifications(Request $request)
    {
        $prefs = [
            'email_alerts' => $request->has('email_alerts'),
            'whatsapp_alerts' => $request->has('whatsapp_alerts'),
            'password_reminders' => $request->has('password_reminders'),
        ];

        Auth::user()->update([
            'notification_preferences' => $prefs
        ]);

        return back()->with('success', 'Notification preferences saved.');
    }


    /* 5️⃣ UPDATE SYSTEM NOTIFICATIONS */
    public function updateSystemNotifications(Request $request)
    {
        $sn = [
            'email_frequency' => $request->email_frequency,
            'push_notifications' => $request->push_notifications,
            'expiry_reminders' => $request->has('expiry_reminders'),
            'breach_alerts' => $request->has('breach_alerts'),
        ];

        Auth::user()->update([
            'system_notifications' => $sn
        ]);

        return back()->with('success', 'System notifications updated.');
    }


    /* 6️⃣ LOGOUT OTHER DEVICES */
    public function logoutOtherDevices(Request $request)
    {
        $request->validate(['password' => 'required']);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->with('error', 'Incorrect password.');
        }

        Auth::logoutOtherDevices($request->password);

        return back()->with('success', 'Logged out from other devices.');
    }


    /* 7️⃣ EXPORT ENCRYPTED VAULT */
    public function exportVault()
{
    $user = auth()->user();

    $passwords = $user->passwordEntries()->get()->map(function($p) {
        return [
            'title' => $p->title,
            'username' => $p->username,
            'password' => $p->password, // OR encrypt here
            'url' => $p->url,
            'category' => $p->category->name ?? null,
            'notes' => $p->notes,
            'created_at' => $p->created_at->toDateTimeString(),
            'updated_at' => $p->updated_at->toDateTimeString(),
        ];
    });

    $export = [
        'exported_at' => now()->toDateTimeString(),
        'user' => $user->email,
        'count' => $passwords->count(),
        'passwords' => $passwords
    ];

    $path = storage_path('app/vault-export.json');
    file_put_contents($path, json_encode($export, JSON_PRETTY_PRINT));

    return response()->download($path)->deleteFileAfterSend(true);
}



    /* 8️⃣ EXPORT CSV */
   public function exportCsv()
{
    $user = auth()->user();

    // Fetch all user passwords
    $passwords = $user->passwordEntries()->get();

    // Build CSV content
    $csvData = "Title,Username,Password,URL,Category,Notes,Created At,Updated At\n";

    foreach ($passwords as $p) {
        $csvData .= '"' . $p->title . '",'
            . '"' . ($p->username ?? '') . '",'
            . '"' . ($p->password ?? '') . '",'
            . '"' . ($p->url ?? '') . '",'
            . '"' . ($p->category->name ?? '') . '",'
            . '"' . ($p->notes ?? '') . '",'
            . '"' . $p->created_at . '",'
            . '"' . $p->updated_at . '"' . "\n";
    }

    // File path
    $filename = 'vault-export-' . now()->format('Y-m-d_H-i-s') . '.csv';
    $path = storage_path('app/' . $filename);

// Save file
file_put_contents($path, $csvData);

// Send email notification when CSV export is performed
$user->notify(new VaultBackupNotification('CSV Export', request()->ip()));

// Download & delete after sending
return response()->download($path)->deleteFileAfterSend(true);
}
// csvfile
public function sampleCsv()
{
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="sample_import.csv"',
    ];

    // Must match your import fields!
    $sample = [
        ['title', 'username', 'password', 'url', 'notes', 'category_id'],
        ['Facebook', 'john@example.com', 'StrongPass123!', 'https://facebook.com', 'Personal account', 1],
        ['Gmail', 'jane@gmail.com', 'MyEmail@2025!', 'https://mail.google.com', 'Work email', 2],
    ];

    // Convert array to CSV string
    $callback = function () use ($sample) {
        $file = fopen('php://output', 'w');
        foreach ($sample as $row) {
            fputcsv($file, $row);
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}


    /* 9️⃣ IMPORT DATA */
   public function importData(Request $request)
{
    $request->validate([
        'import_file' => 'required|file|mimes:csv,txt',
    ]);

    $file = $request->file('import_file')->getRealPath();
    $rows = array_map('str_getcsv', file($file));

    if (count($rows) < 2) {
        return back()->with('error', 'CSV is empty or invalid.');
    }

    // Read header
    $header = array_shift($rows);

    // Normalize headers
    $header = array_map(function ($h) {
        return strtolower(str_replace(' ', '_', trim($h)));
    }, $header);

    foreach ($rows as $row) {

        if (!array_filter($row)) continue;

        $data = array_combine($header, $row);

        // Allowed fields to import
        $allowed = [
            'title',
            'username',
            'password',
            'url',
            'notes',
            'category_id'
        ];

        // Filter fields that match
        $finalData = array_filter(
            $data,
            fn ($key) => in_array($key, $allowed),
            ARRAY_FILTER_USE_KEY
        );

        // Auto encrypt password if exists
        $plain = $finalData['password'] ?? null;

        $finalData['encrypted_password'] = $plain ? encrypt($plain) : null;

        // Save entry
        auth()->user()->passwordEntries()->create([
            'title' => $finalData['title'] ?? null,
            'username' => $finalData['username'] ?? null,
            'password' => $plain ?? null,
            'encrypted_password' => $finalData['encrypted_password'] ?? null,
            'url' => $finalData['url'] ?? null,
            'notes' => $finalData['notes'] ?? null,
            'category_id' => $finalData['category_id'] ?? null,
        ]);
    }

    return back()->with('success', 'CSV imported successfully with automatic encryption!');
}



    /* 🔟 DELETE ACCOUNT */
    public function deleteAccount()
    {
        $user = Auth::user();

        Auth::logout();
        $user->delete();

return redirect()->route('login')->with('success', 'Your account was permanently deleted.');
    }

public function confirmExportVault(Request $request)
{
    $request->validate([
        'password' => 'required|string',
    ]);

    if ($this->checkSensitiveRateLimit('Vault Export Confirm', $request)) {
        return back()->with('error', 'Too many attempts. Please try again after a few minutes.');
    }

    $user = auth()->user();

    if (!Hash::check($request->password, $user->password)) {
        $this->hitSensitiveRateLimit('Vault Export Confirm', $request);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => "Failed vault export confirmation attempt",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('error', 'Incorrect password.');
    }

    $this->clearSensitiveRateLimit('Vault Export Confirm', $request);

    return redirect()->route('settings.exportVault');
}

public function confirmExportCsv(Request $request)
{
    $request->validate([
        'password' => 'required|string',
    ]);

    if ($this->checkSensitiveRateLimit('CSV Export Confirm', $request)) {
        return back()->with('error', 'Too many attempts. Please try again after a few minutes.');
    }

    $user = auth()->user();

    if (!Hash::check($request->password, $user->password)) {
        $this->hitSensitiveRateLimit('CSV Export Confirm', $request);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => "Failed CSV export confirmation attempt",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('error', 'Incorrect password.');
    }

    $this->clearSensitiveRateLimit('CSV Export Confirm', $request);

    return redirect()->route('settings.exportCsv');
}

}
