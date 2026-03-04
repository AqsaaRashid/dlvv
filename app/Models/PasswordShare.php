<?php
// app/Models/PasswordShare.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordShare extends Model
{
    use HasFactory;

    protected $fillable =  ['password_entries_id', 'recipient_email'];
}

