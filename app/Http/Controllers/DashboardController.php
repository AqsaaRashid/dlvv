<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Models\Category;
use App\Models\PasswordEntry;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    
    public function index(Request $request)
{
    


    $categories = Category::visibleForUser()
        ->orderBy('is_default', 'desc')
        ->orderBy('name')
        ->get();

    // ======================================================
    // 🔥 PRIORITY 1 → Open specific password by ID
    // ======================================================
    if ($request->filled('id')) {
        $filteredPasswords = PasswordEntry::where('user_id', Auth::id())
            ->where('id', $request->id)
            ->get();
    } 
    else 
    {
        // ============================
        // 🔍 SEARCH + CATEGORY FILTERS
        // ============================
        $query = PasswordEntry::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('url', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Final filtered results
        $filteredPasswords = $query->latest()->get();
    }

    // ======================================================
    // 🔥 Expired Passwords (older than 30 days)
    // ======================================================
    $expiredPasswords = PasswordEntry::where('user_id', Auth::id())
        ->where(function ($query) {
            $query->where('last_changed_at', '<=', now()->subDays(30))
                  ->orWhere(function ($q) {
                      $q->whereNull('last_changed_at')
                        ->where('created_at', '<=', now()->subDays(30));
                  });
        })
        ->get();

    // ======================================================
    // 🔥 Weak Passwords
    // ======================================================
    $passwords = PasswordEntry::where('user_id', Auth::id())->get();

    $weakPasswords = $passwords->filter(function ($password) {
        try {
            $decrypted = Crypt::decryptString($password->encrypted_password);
        } catch (\Exception $e) {
            return false;
        }
        return \App\Http\Controllers\PasswordEntryController::isWeakPassword($decrypted);
    });

    // ======================================================
    // 🔥 Recent Passwords
    // ======================================================
    $recentPasswords = PasswordEntry::where('user_id', Auth::id())
        ->latest()
        ->take(3)
        ->get();

    // ======================================================
    // 🔥 Activity Logs
    // ======================================================
    $activities = ActivityLog::where('user_id', Auth::id())
        ->latest()
        ->take(10)
        ->get();

    $totalPasswords = PasswordEntry::where('user_id', Auth::id())->count();
    $strongPasswords = $totalPasswords - $weakPasswords->count();

    return view('dashboard', compact(
        'categories',
        'expiredPasswords',
        'weakPasswords',
        'activities',
        'totalPasswords',
        'strongPasswords',
        'recentPasswords',
        'filteredPasswords'
    ));
}

}
