<?php

namespace App\Domain\Auth\Services;

use App\Domain\Auth\Models\RefreshToken;
use App\Domain\Auth\Models\User;
use Illuminate\Support\Str;

class RefreshTokenService {
    private readonly int $refreshTtlMinutes;
    public function __construct() {
        $this->refreshTtlMinutes = (int) config('jwt.refresh_ttl');
    }

    public function create(User $user, ?string $ip, ?string $userAgent, ?string $deviceName = null): string
    {
        $plainToken = Str::random(64);
        $hash = hash('sha256', $plainToken);

        $expiresAt = now()->addMinutes($this->refreshTtlMinutes);

        $user->refreshTokens()->create([
            'token_hash' => $hash,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'device_name' => $deviceName,
            'expires_at' => $expiresAt,
        ]);

        return $plainToken;
    }

    public function findValid(User $user, string $plainToken): ?RefreshToken
    {
        $hash = hash('sha256', $plainToken);

        return $user->refreshTokens()
            ->where('token_hash', $hash)
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    public function revoke(RefreshToken $token): void
    {
        $token->update([
            'revoked_at' => now(),
        ]);
    }

    public function revokeAll(User $user): void
    {
        $user->refreshTokens()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }
}
