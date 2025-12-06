<?php

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Services\GoogleIdTokenVerifier;
use Illuminate\Validation\ValidationException;
use App\Domain\Auth\Models\SocialAccount;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Domain\Auth\Models\User;
use Illuminate\Support\Str;

class SocialLoginAction
{
    public function __construct(
        private readonly GoogleIdTokenVerifier $googleVerifier,
    ) {}

    public function execute(string $provider, string $idToken): User
    {
        return match ($provider) {
            'google' => $this->loginWithGoogle($idToken),
            default => throw ValidationException::withMessages([
                'provider' => ['Unsupported provider.'],
            ]),
        };
    }

    protected function loginWithGoogle(string $idToken): User
    {
        $payload = $this->googleVerifier->verify($idToken);

        if (! $payload) {
            throw ValidationException::withMessages([
                'id_token' => ['Invalid Google ID token.'],
            ]);
        }

        $googleId = $payload['sub'];
        $email = $payload['email'] ?? null;
        $name = $payload['name'] ?? null;

        return DB::transaction(function () use ($googleId, $email, $name, $payload) {
            $social = SocialAccount::where('provider', 'google')
                ->where('provider_user_id', $googleId)
                ->first();

            if ($social) {
                $user = $social->user;

                if (! $user->is_active) {
                    throw ValidationException::withMessages([
                        'email' => ['This account is deactivated.'],
                    ]);
                }

                return $user;
            }

            // No linked social account yet
            $user = User::where('email', $email)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $name ?? $email,
                    'email' => $email,
                    // random password; user can set later
                    'password' => Hash::make(Str::random(32)),
                    'email_verified_at' => now(), // Google email is already verified
                    'is_active' => true,
                ]);
            }

            SocialAccount::create([
                'user_id' => $user->id,
                'provider' => 'google',
                'provider_user_id' => $googleId,
                'provider_email' => $email,
            ]);

            return $user;
        });
    }
}
