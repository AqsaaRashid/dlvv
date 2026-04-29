<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\User;
use App\Models\SocialAccount; // ✅ Added for social accounts
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
use App\Mail\SharePasswordEntry;
use App\Mail\PasswordCreatedNotification;
use Illuminate\Support\Facades\Mail;
use App\Models\PasswordEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use App\Models\Notification;
use Illuminate\Support\Facades\Storage;
use App\Notifications\VaultBackupNotification;
use App\Notifications\PasswordRevealedNotification;
use Illuminate\Support\Facades\RateLimiter;
use App\Notifications\RateLimitSecurityNotification;
class PasswordEntryController extends Controller
{
    public static function isWeakPassword($password)
    {
        return strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[\W]/', $password); // symbols
    }

    public function __construct()
    {
        $this->middleware('auth');
    }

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

        return response()->json([
            'success' => false,
            'message' => 'Too many attempts. Please try again after a few minutes.',
        ], 429);
    }

    return null;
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
   public function index(Request $request)
{
    $search = $request->input('search');

    // Base Query
    $query = PasswordEntry::with('socialAccounts')
        ->where('user_id', Auth::id());

    // 🔥 1) If ID is given -> show ONLY that password
    if ($request->filled('id')) {
$entries = $query->where('id', $request->id)->paginate(3);

        $categories = Category::visibleForUser()
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();

        $totalPasswords = PasswordEntry::where('user_id', auth()->id())->count();

        return view('passwords.index', compact('entries', 'categories', 'totalPasswords'));
    }

    // 🔍 2) Apply Search Filter
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('username', 'like', '%' . $search . '%')
              ->orWhere('url', 'like', '%' . $search . '%')
              ->orWhere('title', 'like', '%' . $search . '%');
        });
    }

    // Load Categories
    $categories = Category::visibleForUser()
        ->orderBy('is_default', 'desc')
        ->orderBy('name')
        ->get();

    // Default: show all passwords
    $entries = $query->paginate(3);

    // Count total passwords
    $totalPasswords = PasswordEntry::where('user_id', auth()->id())->count();

    return view('passwords.index', compact('entries', 'categories', 'totalPasswords'));
}

    public function create()
    {
          $categories = Category::visibleForUser()
    ->orderBy('is_default', 'desc')
    ->orderBy('name')
    ->get();

        

        return view('passwords.create', compact('categories'));
    }

    public function suggestEmails(Request $request)
    {
        $query = $request->input('q');

        $userEmails = DB::table('users')
            ->where('email', 'LIKE', '%' . $query . '%')
            ->pluck('email');

        $sharedEmails = DB::table('password_shares')
            ->where('recipient_email', 'LIKE', '%' . $query . '%')
            ->pluck('recipient_email');

        $emails = $userEmails
            ->merge($sharedEmails)
            ->unique()
            ->values()
            ->take(5);

        return response()->json($emails);
    }

    public function sharePublic(Request $request)
    {
        $entry = PasswordEntry::findOrFail($request->entry_id);
        $entry->shared_with_team = true;
        $entry->save();

        ActivityLog::create([
            'user_id'   => Auth::id(),
            'action'    => "Shared entry '{$entry->title}' with team (public)",
            'ip_address'=> $request->ip(),
        ]);

        return response()->json(['success' => true]);
    }

    public function share(Request $request)
    {
        $request->validate([
            'recipient_email' => 'required|email',
            'entry_id' => 'required|exists:password_entries,id',
        ]);

        try {
            $entry = PasswordEntry::findOrFail($request->entry_id);

            $link = URL::temporarySignedRoute(
                'passwords.show',
                now()->addHours(24),
                ['id' => $entry->id]
            );

            $details = ['link' => $link];

            Mail::to($request->recipient_email)
                ->send(new SharePasswordEntry($details));

            DB::table('password_shares')->insert([
                'password_entry_id' => $request->entry_id,
                'recipient_email' => $request->recipient_email,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            ActivityLog::create([
                'user_id'   => Auth::id(),
                'action'    => "Shared entry '{$entry->title}' with {$request->recipient_email}",
                'ip_address'=> $request->ip(),
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mail error: ' . $e->getMessage()
            ]);
        }
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string',
        'username' => 'nullable|string',
        'password' => 'required|string',
        'url' => 'required|string',
        'notes' => 'nullable|string',
        'logo' => 'nullable|image|max:2048',
        'category_id' => 'nullable|exists:categories,id',

        // ✅ Social accounts validation
        'social_accounts.*.platform' => 'nullable|string',
        'social_accounts.*.username' => 'nullable|string',
        'social_accounts.*.password' => 'nullable|string',
        'social_accounts.*.url' => 'nullable|string',
        'social_accounts.*.notes' => 'nullable|string',

        // ✅ New field for scheduling reset
        'reset_scheduled' => 'nullable|boolean',
    ]);

    $logoPath = null;
    if ($request->hasFile('logo')) {
        $logoPath = $request->file('logo')->store('password_logos', 'public');
    }

    // ✅ Determine reset schedule choice
    $scheduleReset = $request->boolean('reset_scheduled');
    $resetAt = $scheduleReset ? now()->addDays(30) : null;

    $entry = PasswordEntry::create([
        'user_id' => Auth::id(),
        'title' => (string) $request->title,
        'username' => (string) $request->username,
        'encrypted_password' => Crypt::encryptString((string) $request->password),
        'url' => (string) $request->url,
        'notes' => (string) $request->notes,
        'logo' => $logoPath,
        'category_id' => $request->category_id,
        'last_changed_at' => now(), // ✅ set on creation
        'reset_scheduled' => $scheduleReset, // ✅ new
        'reset_at' => $resetAt, // ✅ new
    ]);

    // ✅ Save social accounts if provided
    if ($request->filled('social_accounts')) {
        foreach ($request->social_accounts as $social) {
            if (!empty($social['platform']) && !empty($social['password'])) {
                SocialAccount::create([
                    'password_entry_id' => $entry->id,
                    'platform' => $social['platform'],
                    'username' => $social['username'],
                    'encrypted_password' => Crypt::encryptString($social['password']),
                    'url' => $social['url'],
                    'notes' => $social['notes'],
                ]);
            }
        }
    }
     $decrypted = $request->password;
$entry->health = self::isWeakPassword($decrypted) ? 'Weak' : 'Strong';
$entry->save();

if ($entry->health === 'Weak') {
    Notification::create([
        'user_id' => Auth::id(),
        'title' => 'Weak Password Detected',
        'message' => "The password for '{$entry->title}' is weak. Please update it with a stronger one.",
        'is_read' => false,
    ]);
}

    $user = Auth::user();
    $admins = User::role('Admin')->pluck('email')->toArray();

    Mail::to($user->email)
        ->cc($admins)
        ->send(new PasswordCreatedNotification(
            $user,
            $entry->title,
            $entry->username,
            $entry->url,
            $entry->id,
            $entry->notes
        ));

    ActivityLog::create([
        'user_id'   => Auth::id(),
        'action'    => "Created new entry '{$entry->title}'" . ($scheduleReset ? " (reset scheduled for {$resetAt->toDateString()})" : ''),
        'ip_address'=> $request->ip(),
    ]);

    return redirect()->route('passwords.index')->with('success',
        $scheduleReset
            ? 'Password saved and scheduled for reset after 30 days!'
            : 'Password saved and email sent!'
    );
}


    public function edit($id)
{
    $user = Auth::user();

    if ($user->hasRole('Admin')) {
        $entry = PasswordEntry::with('socialAccounts')->findOrFail($id);
    } else {
        // Only show if created by this user
        $entry = PasswordEntry::with('socialAccounts')
            ->where('user_id', $user->id)
            ->where('shared_with_team', false) // optional safety
            ->findOrFail($id);
    }

     $categories = Category::visibleForUser()
    ->orderBy('is_default', 'desc')
    ->orderBy('name')
    ->get();


    return view('passwords.edit', compact('entry', 'categories'));
}


    public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string',
        'username' => 'nullable|string',
        'password' => 'nullable|string',
        'url' => 'required|string',
        'notes' => 'nullable|string',
        'logo' => 'nullable|image|max:2048',
        'category_id' => 'nullable|exists:categories,id',
        'social_accounts.*.id' => 'nullable|integer',
        'social_accounts.*.platform' => 'nullable|string',
        'social_accounts.*.username' => 'nullable|string',
        'social_accounts.*.password' => 'nullable|string',
        'social_accounts.*.url' => 'nullable|string',
        'social_accounts.*.notes' => 'nullable|string',
        'reset_scheduled' => 'nullable|boolean',
    ]);

    $user = Auth::user();

    // 🔒 Allow only owner (or admin)
    if ($user->hasRole('Admin')) {
        $entry = PasswordEntry::with('socialAccounts')->findOrFail($id);
    } else {
        $entry = PasswordEntry::with('socialAccounts')
            ->where('user_id', $user->id)
            ->where('shared_with_team', false) // block team-shared ones
            ->findOrFail($id);
    }

    // Continue with your existing update logic here...


    $entry->category_id = $request->category_id;

    // Logo update
    if ($request->hasFile('logo')) {
        if ($entry->logo && Storage::disk('public')->exists($entry->logo)) {
            Storage::disk('public')->delete($entry->logo);
        }
        $entry->logo = $request->file('logo')->store('password_logos', 'public');
    }

    // Main fields update
    $entry->title = $request->title;
    $entry->username = $request->username;
    $weakPasswordDetected = false;

if ($request->filled('password')) {
    $entry->encrypted_password = Crypt::encryptString($request->password);
    $entry->last_changed_at = now();

    $decrypted = $request->password;
    $entry->health = self::isWeakPassword($decrypted) ? 'Weak' : 'Strong';

    if ($entry->health === 'Weak') {
        $weakPasswordDetected = true;
    }
}

    $entry->url = $request->url;
    $entry->notes = $request->notes;

    // ✅ Update reset schedule fields
    $scheduleReset = $request->boolean('reset_scheduled');
    $entry->reset_scheduled = $scheduleReset;
    $entry->reset_at = $scheduleReset ? now()->addDays(30) : null;

    $entry->save();

    if ($weakPasswordDetected) {
    Notification::create([
        'user_id' => Auth::id(),
        'title' => 'Weak Password Updated',
        'message' => "The updated password for '{$entry->title}' is still weak. Consider using a stronger password.",
        'is_read' => false,
    ]);
}

    // Handle social accounts
    $submittedIds = [];

    if ($request->filled('social_accounts')) {
        foreach ($request->social_accounts as $social) {
            if (!empty($social['id'])) {
                // Existing account → update
                $account = SocialAccount::where('password_entry_id', $entry->id)
                    ->where('id', $social['id'])
                    ->first();

                if ($account) {
                    $account->platform = $social['platform'];
                    $account->username = $social['username'];
                    if (!empty($social['password'])) {
                        $account->encrypted_password = Crypt::encryptString($social['password']);
                    }
                    $account->url = $social['url'];
                    $account->notes = $social['notes'];
                    $account->save();

                    $submittedIds[] = $account->id;
                }
            } else {
                // New account → create
                if (!empty($social['platform'])) {
                    $newAccount = SocialAccount::create([
                        'password_entry_id' => $entry->id,
                        'platform' => $social['platform'],
                        'username' => $social['username'],
                        'encrypted_password' => !empty($social['password'])
                            ? Crypt::encryptString($social['password'])
                            : '',
                        'url' => $social['url'],
                        'notes' => $social['notes'],
                    ]);
                    $submittedIds[] = $newAccount->id;
                }
            }
        }
    }

    // Delete accounts not in the submitted list (optional)
    SocialAccount::where('password_entry_id', $entry->id)
        ->whereNotIn('id', $submittedIds)
        ->delete();

    ActivityLog::create([
        'user_id'   => Auth::id(),
        'action'    => "Updated entry '{$entry->title}'" . ($scheduleReset ? " (reset scheduled for {$entry->reset_at->toDateString()})" : ''),
        'ip_address'=> $request->ip(),
    ]);

    return redirect()->route('passwords.index')->with('success',
        $scheduleReset
            ? 'Password updated and scheduled for reset after 30 days!'
            : 'Password updated!'
    );
}


    public function destroy($id)
{
    $user = Auth::user();

    if ($user->hasRole('Admin')) {
        $entry = PasswordEntry::findOrFail($id);
    } else {
        $entry = PasswordEntry::where('user_id', $user->id)
            ->where('shared_with_team', false)
            ->findOrFail($id);
    }

    if ($entry->logo && Storage::disk('public')->exists($entry->logo)) {
        Storage::disk('public')->delete($entry->logo);
    }

    $entry->delete();

    ActivityLog::create([
        'user_id'   => Auth::id(),
        'action'    => "Deleted entry '{$entry->title}'",
        'ip_address'=> request()->ip(),
    ]);

    return redirect()->route('passwords.index')->with('success', 'Password deleted successfully.');
}


  public function decrypt(Request $request)
{
    $request->validate([
        'entry_id' => 'required|exists:password_entries,id',
        'auth_password' => 'required|string',
    ]);

    $limited = $this->checkSensitiveRateLimit('Password Reveal', $request);

    if ($limited) {
        return $limited;
    }

    $user = Auth::user();

    if (!Hash::check($request->auth_password, $user->password)) {
        $this->hitSensitiveRateLimit('Password Reveal', $request);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => "Failed password reveal attempt",
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Incorrect password.',
        ]);
    }

    if ($user->hasRole('Admin')) {
        $entry = PasswordEntry::findOrFail($request->entry_id);
    } else {
        $entry = PasswordEntry::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere('shared_with_team', true);
        })->findOrFail($request->entry_id);
    }

    try {
        $decryptedPassword = Crypt::decryptString($entry->encrypted_password);

        ActivityLog::create([
            'user_id'   => Auth::id(),
            'action'    => "Decrypted password for entry '{$entry->title}'",
            'ip_address'=> $request->ip(),
        ]);

        $user->notify(new PasswordRevealedNotification($entry->title, $request->ip()));

        $this->clearSensitiveRateLimit('Password Reveal', $request);

        return response()->json([
            'success' => true,
            'password' => $decryptedPassword,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error decrypting the password.',
        ]);
    }
}
    // new one
   public function decryptSocial(Request $request)
{
    $request->validate([
        'account_id'   => 'required|exists:social_accounts,id',
        'auth_password'=> 'required|string',
    ]);

    $limited = $this->checkSensitiveRateLimit('Social Password Reveal', $request);

    if ($limited) {
        return $limited;
    }

    $user = Auth::user();

    if (!Hash::check($request->auth_password, $user->password)) {
        $this->hitSensitiveRateLimit('Social Password Reveal', $request);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => "Failed social password reveal attempt",
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Incorrect password.',
        ]);
    }

    $account = \App\Models\SocialAccount::with('passwordEntry')
        ->where('id', $request->account_id)
        ->firstOrFail();

    if (!$user->hasRole('Admin')) {
        $belongs = $account->passwordEntry->user_id === $user->id || $account->passwordEntry->shared_with_team;

        if (!$belongs) {
            abort(403);
        }
    }

    try {
        $pwd = Crypt::decryptString($account->encrypted_password);

        ActivityLog::create([
            'user_id'   => Auth::id(),
            'action'    => "Decrypted social account ({$account->platform}) for entry '{$account->passwordEntry->title}'",
            'ip_address'=> $request->ip(),
        ]);

        $user->notify(new PasswordRevealedNotification(
            $account->platform . ' social account under ' . $account->passwordEntry->title,
            $request->ip()
        ));

        $this->clearSensitiveRateLimit('Social Password Reveal', $request);

        return response()->json([
            'success' => true,
            'password' => $pwd
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error decrypting the password.'
        ]);
    }
}
    //  end

    public function show($id)
    {
        $entry = PasswordEntry::with('socialAccounts')->findOrFail($id); // ✅ show with socials

        ActivityLog::create([
            'user_id'   => Auth::id(),
            'action'    => "Viewed details for entry '{$entry->title}'",
            'ip_address'=> request()->ip(),
        ]);

        return view('passwords.show', compact('entry'));
    }

    public function getSuggestions(Request $request)
    {
        $search = $request->input('query');

        $query = PasswordEntry::query();

        if (!Auth::user()->hasRole('Admin')) {
            $query->where(function ($q) {
                $q->where('user_id', Auth::id())
                    ->orWhere('shared_with_team', true);
            });
        }

        $suggestions = $query->where(function ($q) use ($search) {
            $q->where('username', 'like', '%' . $search . '%')
                ->orWhere('url', 'like', '%' . $search . '%');
        })->limit(5)->pluck('url');

        return response()->json($suggestions);
    }




  public function tableView(Request $request)
{
    // Fetch all categories for the dropdown
    $categories = Category::visibleForUser()
        ->orderBy('is_default', 'desc')
        ->orderBy('main_category')
        ->orderBy('sub_category')
        ->get();

    // Base query
    $query = \App\Models\PasswordEntry::with(['socialAccounts', 'category'])
        ->where('user_id', Auth::id());

    // Search filter
    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('username', 'like', "%{$search}%")
              ->orWhere('url', 'like', "%{$search}%");
        });
    }

    // Category filter
    if ($request->category === "0") {
        $query->whereNull('category_id'); // Uncategorized
    } elseif ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    // Get results
    $entries = $query->latest()->get();

    return view('passwords.table', compact('entries', 'categories'));
}


public function frontable(Request $request)
{
$query = PasswordEntry::where('user_id', Auth::id());
$sort = $request->input('sort');

    if ($request->filter === 'strong') {
        $query->where('health', 'Strong');
    } elseif ($request->filter === 'weak') {
        $query->where('health', 'Weak');
    } elseif ($request->filter === 'outdated') {
        // ✅ Reuse expired password logic here
        $query->where(function ($query) {
            // Case 1: Scheduled reset date reached
            $query->where(function ($q) {
                $q->where('reset_scheduled', true)
                  ->whereNotNull('reset_at')
                  ->where('reset_at', '<=', now());
            })
            // Case 2: No schedule but 30 days passed since last change or creation
            ->orWhere(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNotNull('last_changed_at')
                        ->where('last_changed_at', '<=', now()->subDays(30));
                })
                ->orWhere(function ($sub) {
                    $sub->whereNull('last_changed_at')
                        ->where('created_at', '<=', now()->subDays(30));
                });
            });
        });
    }

    switch ($sort) {
        case 'title_asc':
            $query->orderBy('title', 'asc');
            break;
        case 'title_desc':
            $query->orderBy('title', 'desc');
            break;
        case 'updated_asc':
            $query->orderBy('updated_at', 'asc');
            break;
        case 'updated_desc':
        default:
            $query->orderBy('updated_at', 'desc');
            break;
    }

    if ($request->category) {
        $query->where('category_id', $request->category);
    }
    

    $passwords = $query->paginate(90);
$categories = Category::visibleForUser()
    ->orderBy('is_default', 'desc')
    ->orderBy('name')
    ->get();

    return view('passwords.frontable', compact('passwords', 'categories' ,'sort'));
}




   public function expired()
{
    $expiredPasswords = PasswordEntry::where('user_id', Auth::id())
        ->where(function ($query) {
            // Case 1: Scheduled reset date reached
            $query->where(function ($q) {
                $q->where('reset_scheduled', true)
                  ->whereNotNull('reset_at')
                  ->where('reset_at', '<=', now());
            })
            // Case 2: No schedule but 30 days passed since last change or creation
            ->orWhere(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNotNull('last_changed_at')
                        ->where('last_changed_at', '<=', now()->subDays(30));
                })
                ->orWhere(function ($sub) {
                    $sub->whereNull('last_changed_at')
                        ->where('created_at', '<=', now()->subDays(30));
                });
            });
        })
        ->get();

    return view('passwords.expired', compact('expiredPasswords'));
}


    public function weak()
    {
        $passwords = PasswordEntry::where('user_id', Auth::id())->get();

        $weakPasswords = $passwords->filter(function ($password) {
            try {
                $decrypted = Crypt::decryptString($password->encrypted_password);
            } catch (\Exception $e) {
                return false;
            }
            return self::isWeakPassword($decrypted);
        });

       

        return view('passwords.weak', compact('weakPasswords'));
    }
    // backup!!
    public function backup()
{
   $user = Auth::user();

    // Fetch all password entries with social accounts
    $passwords = PasswordEntry::with('socialAccounts')
        ->where('user_id', $user->id)
        ->get();

    $filename = "password_backup_full_" . now()->format('Y-m-d_H-i-s') . ".csv";
    $filepath = storage_path("app/public/{$filename}");

    $handle = fopen($filepath, 'w');

    // 🔥 Dynamically get all columns from password_entries table
    $passwordColumns = \Schema::getColumnListing('password_entries');

    // 🔥 Add decrypted password field manually
    if (!in_array('decrypted_password', $passwordColumns)) {
        $passwordColumns[] = 'decrypted_password';
    }

    // 🔥 Add social accounts as JSON
    $passwordColumns[] = 'social_accounts';

    // Write header row
    fputcsv($handle, $passwordColumns);

    foreach ($passwords as $p) {

        // Decrypt main password
        try {
            $decrypted = Crypt::decryptString($p->encrypted_password);
        } catch (\Exception $e) {
            $decrypted = 'ERROR';
        }

        // Convert entry to array
        $data = $p->toArray();

        // Add decrypted password to array
        $data['decrypted_password'] = $decrypted;

        // 🔥 Prepare social accounts data
        $socialFormatted = [];

        foreach ($p->socialAccounts as $s) {

            try {
                $socialDecrypted = Crypt::decryptString($s->encrypted_password);
            } catch (\Exception $e) {
                $socialDecrypted = 'ERROR';
            }

            $socialFormatted[] = [
                'platform'  => $s->platform,
                'username'  => $s->username,
                'password'  => $socialDecrypted,
                'url'       => $s->url,
                'notes'     => $s->notes,
            ];
        }

        // Convert array to JSON string
        $data['social_accounts'] = json_encode($socialFormatted);

        // Export row in same order as header
        $row = [];
        foreach ($passwordColumns as $col) {
            $row[] = $data[$col] ?? '';
        }

        fputcsv($handle, $row);
    }

    fclose($handle);

    // Update last backup timestamp
    $user->update([
    'last_backup_at' => now(),
]);

$user->notify(new VaultBackupNotification('Backup', request()->ip()));

$user->refresh();

    // Download CSV & auto-delete after
    return response()->download($filepath)->deleteFileAfterSend(true);
}
// trashbin
public function trash()
{
    $trash = PasswordEntry::onlyTrashed()
        ->where('user_id', auth()->id())
        ->get();

    return view('passwords.trash', compact('trash'));
}

public function restore($id)
{
    PasswordEntry::onlyTrashed()->findOrFail($id)->restore();
    return back()->with('success', 'Password restored successfully!');
}

public function forceDelete($id)
{
    PasswordEntry::onlyTrashed()->findOrFail($id)->forceDelete();
    return back()->with('success', 'Password permanently deleted.');
}

// showw
public function showw($id)
{
    $entry = PasswordEntry::with('socialAccounts')->findOrFail($id);
    return view('passwords.showw', compact('entry'));
}
// social
public function editSocial($id)
{
    $account = SocialAccount::findOrFail($id);
    return view('social.edit', compact('account'));
}
public function updateSocial(Request $request, $id)
{
    $request->validate([
        'platform' => 'required|string',
        'username' => 'nullable|string',
        'password' => 'nullable|string',
        'url' => 'nullable|string',
        'notes' => 'nullable|string',
    ]);

    $acc = SocialAccount::findOrFail($id);

    $acc->platform = $request->platform;
    $acc->username = $request->username;
    $acc->url = $request->url;
    $acc->notes = $request->notes;

    if ($request->filled('password')) {
        $acc->encrypted_password = Crypt::encryptString($request->password);
    }

    $acc->save();

    return back()->with('success', 'Social account updated successfully.');
}
public function deleteSocial($id)
{
    $acc = SocialAccount::findOrFail($id);
    $acc->delete();

    return back()->with('success', 'Social account deleted.');
}


public function securityPage()
{
    return view('security.trust');
}

public function backupConfirm(Request $request)
{
    $request->validate([
        'password' => 'required|string',
    ]);

    $limited = $this->checkSensitiveRateLimit('Backup Confirm', $request);

    if ($limited) {
        return back()->with('error', 'Too many failed backup attempts. Please try again after a few minutes.');
    }

    $user = auth()->user();

    if (!Hash::check($request->password, $user->password)) {
        $this->hitSensitiveRateLimit('Backup Confirm', $request);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => "Failed backup confirmation attempt",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('error', 'Incorrect password.');
    }

    $this->clearSensitiveRateLimit('Backup Confirm', $request);

    return redirect()->route('passwords.backup');
}

}
