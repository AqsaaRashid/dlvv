<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class SecurityController extends Controller
{
    public function updateIpRestriction(Request $request)
    {
        $request->validate([
            'enabled' => 'required|boolean',
            'allowed_ips' => 'nullable|string',
        ]);

        $allowed = $request->allowed_ips
            ? array_map('trim', explode(',', $request->allowed_ips))
            : [];

        $user = auth()->user();

        $user->update([
            'ip_restriction_enabled' => $request->enabled,
            'allowed_ips' => $allowed,
        ]);

        return back()->with('success', 'IP Restriction Updated');
    }

    public function quickEnable(Request $request)
{
    $user = auth()->user();
    $currentIp = $request->ip();

    $user->update([
        'ip_restriction_enabled' => true,
        'allowed_ips' => [$currentIp], // store as array
    ]);

    return back()->with('success', 'IP Restriction enabled with your IP: ' . $currentIp);
}
public function disable(Request $request)
    {
        $user = auth()->user();

        $user->update([
            'ip_restriction_enabled' => false,
            'allowed_ips' => null,
        ]);

        return back()->with('success', 'IP Restriction disabled.');
    }




    public function lock(Request $request)
    {
        session(['vault_locked' => true]);
        return response()->json(['locked' => true]);
    }

    public function locked()
    {
        // Always show lock screen
        return view('security.locked');
    }
}



