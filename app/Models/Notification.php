<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Notification.php

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'is_read'
    ];
}