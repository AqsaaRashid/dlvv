<?php


namespace App\Models;
use App\Models\Traits\BelongsToTenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;




class PasswordEntry extends Model
{


 use BelongsToTenant;
    use SoftDeletes;

    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'username',
        'encrypted_password',
        'url',
        'health',
        'logo',
        'category_id',
        'notes',
        'last_changed_at',
        'tenant_id',
    ];
// Check if password is expired
    public function isExpired($days = 60)
    {
        $lastChanged = $this->last_changed_at ?? $this->created_at;
        return now()->diffInDays($lastChanged) >= $days;
    }
    /**
     * Get the user that owns the password entry.
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function socialAccounts()
{
    return $this->hasMany(SocialAccount::class);
}
public function category()
    {
        return $this->belongsTo(Category::class);
    }

}

