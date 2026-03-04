<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VaultLockMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
{
    if (session('vault_locked')) {
        if (!$request->is('password/confirm') && !$request->is('vault/unlock')) {
            return redirect()->route('vault.locked');
        }
    }

    return $next($request);
}

}
