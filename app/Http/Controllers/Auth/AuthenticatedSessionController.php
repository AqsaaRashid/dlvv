<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Http\Requests\Auth\LoginRequest;
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */

public function store(LoginRequest $request): RedirectResponse
{
    // 1) Verify credentials
    $request->authenticate();

    // 2) Prevent session fixation
    $request->session()->regenerate();

    $user = Auth::user();

    // 3) Default "intended" URL -> dashboard (works for both normal + 2FA flows)
    $request->session()->put('url.intended', route('dashboard'));

    // 4) If user has 2FA enabled, send them to OTP screen
    if (!empty($user->two_factor_secret)) {
        // mark who is pending 2FA
        $request->session()->put('two_factor:user_id', $user->id);

        // temporarily log out to block access until verified
        Auth::logout();

        // keep session (so above values persist), just refresh CSRF token
        $request->session()->regenerateToken();

        return redirect()->route('two-factor.show');
    }

    // 5) Otherwise, go to intended (falls back to /dashboard)
    return redirect()->intended(route('dashboard'));
}



    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login');
    }
}
