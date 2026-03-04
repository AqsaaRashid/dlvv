<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PasswordEntry;

class PurgeOldPasswords extends Command
{
    protected $signature = 'purge:old-passwords';
    protected $description = 'Permanently delete passwords older than 30 days from trash';

    public function handle()
    {
        PasswordEntry::onlyTrashed()
            ->where('deleted_at', '<', now()->subDays(30))
            ->forceDelete();

        $this->info('Old trashed passwords purged successfully.');
    }
}
