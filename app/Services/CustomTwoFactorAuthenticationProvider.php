<?php

namespace App\Services;

use Laravel\Fortify\TwoFactorAuthenticationProvider as BaseProvider;

class CustomTwoFactorAuthenticationProvider extends BaseProvider
{
    public function verify($secret, $code, $window = null)
    {
        // Force window=1 (accept previous/next 30s)
        return parent::verify($secret, $code, $window ?? 1);
    }
}
