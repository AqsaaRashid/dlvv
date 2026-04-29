<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Models\UserDevice;
use App\Notifications\NewDeviceLoginNotification;

class DetectNewDeviceLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        $ip = request()->ip();
        $agent = request()->userAgent();

        $deviceHash = hash('sha256', $user->id . $ip . $agent);

        $exists = UserDevice::where('device_hash', $deviceHash)->first();

        if (!$exists) {
            UserDevice::create([
                'user_id' => $user->id,
                'ip_address' => $ip,
                'user_agent' => $agent,
                'device_hash' => $deviceHash,
                'last_login_at' => now(),
            ]);

            $user->notify(new NewDeviceLoginNotification($ip, $agent));
        } else {
            $exists->update([
                'last_login_at' => now()
            ]);
        }
    }
}