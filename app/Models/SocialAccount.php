<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'password_entry_id',
        'platform',
        'username',
        'encrypted_password',
        'url',
        'notes',
    ];

    public function passwordEntry()
    {
        return $this->belongsTo(PasswordEntry::class);
    }
}
