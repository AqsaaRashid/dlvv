<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'timezone',
        'workspace',
        'phone',
        'last_backup_at',
        'ip_restriction_enabled',
        'allowed_ips',

        // 🔥 IMPORTANT FOR MULTI-TENANT
        'tenant_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_backup_at' => 'datetime',
            'ip_restriction_enabled' => 'boolean',
            'allowed_ips' => 'array',
        ];
    }

    /**
     * Relationship: User → Tenant (Company)
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Relationship: User → Password Entries
     */
    public function passwordEntries()
    {
        return $this->hasMany(PasswordEntry::class);
    }

    /**
     * Helper: Check if Super Admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('SuperAdmin');
    }
}