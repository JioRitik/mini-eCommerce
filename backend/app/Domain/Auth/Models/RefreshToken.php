<?php

namespace App\Domain\Auth\Models;

use Illuminate\Database\Eloquent\Model;

class RefreshToken extends Model
{
     protected $fillable = [
        'token_hash',
        'expires_at',
        'ip_address',
        'user_agent',
        'device_name',
        'last_used_at',
        'revoked_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_used_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isValid(): bool
    {
        return is_null($this->revoked_at) && now()->lessThan($this->expires_at);
    }
}
