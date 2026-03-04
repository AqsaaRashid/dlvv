<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\FailedTwoFactorLoginResponse as FailedTwoFactorLoginResponseContract;

class CustomFailedTwoFactorLoginResponse implements FailedTwoFactorLoginResponseContract
{
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['message' => __('The provided two factor authentication code was invalid.')], 422);
        }

        return redirect()->route('two-factor.challenge') // 👈 sahi route
            ->withErrors(['code' => __('The provided two factor authentication code was invalid.')]);
    }
}
