<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SharedPasswordLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'password_entry_id', 'token', 'type', 'recipient_email'
    ];

    public function passwordEntry()
    {
        return $this->belongsTo(PasswordEntry::class);
    }
}

