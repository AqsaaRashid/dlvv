<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Mail\PasswordExpiryNotification;
use Illuminate\Support\Facades\Mail;

class NotifyExpiredPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notify-expired-passwords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications to users for passwords that have expired (older than 60 days).';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired passwords...');

        // Fetch all users with their passwords
        $users = User::with('passwordEntries')->get();

        foreach ($users as $user) {
            // Filter expired passwords (older than 60 days)
            $expiredPasswords = $user->passwordEntries->filter(function ($password) {
                $lastChanged = $password->last_changed_at ?? $password->created_at;
                return now()->diffInDays($lastChanged) >= 60;
            });

            if ($expiredPasswords->count() > 0) {
                // Send notification email
                Mail::to($user->email)->send(new PasswordExpiryNotification($expiredPasswords));

                $this->info("Sent notification to {$user->email} for {$expiredPasswords->count()} expired password(s).");
            }
        }

        $this->info('Expired password check completed.');
    }
}
