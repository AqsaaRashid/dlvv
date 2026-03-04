<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'user_id',
        'main_category',
        'sub_category',
        'description',
        'is_default',
        'tenant_id'
    ];

    public function scopeVisibleForUser($query)
    {
        return $query->where(function ($q) {
            $q->where('is_default', true)
              ->orWhere('tenant_id', auth()->user()->tenant_id);
        });
    }

    public function passwordEntries()
    {
        return $this->hasMany(PasswordEntry::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}