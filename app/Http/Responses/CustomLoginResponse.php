<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class CustomLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        // 🚀 Redirect everyone to the dashboard after login
        return redirect()->intended('/dashboard');
    }
}
