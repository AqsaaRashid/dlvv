<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureTwoFactorIsVerified
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        // Agar user login hai aur usne 2FA enable kiya hua hai
        if ($user && $user->two_factor_secret) {
            // Agar abhi OTP verify nahi kiya, to redirect kardo challenge pe
            if (! session('two_factor_authenticated')) {
                return redirect()->route('two-factor.login');
            }
        }

        return $next($request);
    }
}
