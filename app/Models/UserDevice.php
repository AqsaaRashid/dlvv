<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'device_hash',
        'last_login_at',
    ];
}