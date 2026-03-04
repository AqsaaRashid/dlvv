<?php

namespace App\Http\Middleware;

use Closure;

class IpRestriction
{
   public function handle($request, Closure $next)
{
    $user = auth()->user();

    if (!$user) {
        return $next($request);
    }

    // Admin bypass
    if ($user->hasRole('Admin')) {
        return $next($request);
    }

    if (!$user->ip_restriction_enabled) {
        return $next($request);
    }

    $currentIp = $request->ip();
    $allowed = $user->allowed_ips ?? [];

    if (!in_array($currentIp, $allowed)) {
        abort(403, "Your IP is not allowed to access this account.");
    }

    return $next($request);
}


}
