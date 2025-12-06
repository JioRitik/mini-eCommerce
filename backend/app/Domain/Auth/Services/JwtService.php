<?php

namespace App\Domain\Auth\Services;

use App\Domain\Auth\Models\User;
use Illuminate\Support\Str;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;


class JwtService {
    private readonly string $secret;
        private readonly string $algo;
        private readonly string $issuer;
        private readonly string $audience;
        private readonly int $accessTtlMinutes;

    public function __construct() {
        $config = config('jwt');
        $this->secret =  $config['secret'];
        $this->algo =  $config['algo'];
        $this->issuer =  $config['issuer'];
        $this->audience =  $config['audience'];
        $this->accessTtlMinutes =  (int) $config['access_ttl'];
    }

    public function createAccessToken(User $user): string {
        $now = now();
        $exp = $now->copy()->addMinutes($this->accessTtlMinutes);

        $payload = [
            'iss' => $this->issuer,
            'aud' => $this->audience,
            'iat' => $now->timestamp,
            'nbf' => $now->timestamp,
            'exp' => $exp->timestamp,
            'jti' => (string) Str::uuid(),

            // app-specific claims
            'sub' => $user->uuid,
            'uid' => $user->id,
        ];
        return JWT::encode($payload, $this->secret, $this->algo);
    }

    public function decode(string $token): object {
        return JWT::decode($token, new Key($this->secret, $this->algo));
    }
}
