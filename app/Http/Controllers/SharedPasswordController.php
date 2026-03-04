<?php

namespace App\Http\Controllers;

use App\Models\SharedPasswordLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SharedPasswordController extends Controller
{
    public function view($token)
    {
        $share = SharedPasswordLink::where('token', $token)->firstOrFail();
        return view('shared.view', compact('share'));
    }

    public function decrypt(Request $request)
    {
        $share = SharedPasswordLink::where('token', $request->token)->firstOrFail();

        if (!Auth::check() || !Hash::check($request->auth_password, Auth::user()->password)) {
            return response()->json(['success' => false, 'message' => 'Password incorrect']);
        }

        $entry = $share->passwordEntry;

        return response()->json([
            'success' => true,
            'data' => [
                'title' => $entry->title,
                'username' => $entry->username,
                'password' => decrypt($entry->encrypted_password),
                'url' => $entry->url,
                'notes' => $entry->notes,
            ]
        ]);
    }
}

