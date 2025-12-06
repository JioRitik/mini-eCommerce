<?php

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Services\RefreshTokenService;
use App\Domain\Auth\Services\JwtService;
use App\Domain\Auth\Models\User;
use Illuminate\Http\Request;

class IssueTokensAction
{
    public function __construct(
        private readonly JwtService $jwtService,
        private readonly RefreshTokenService $refreshTokenService,
    ) {}

    public function execute(User $user, Request $request): array
    {
        $accessToken = $this->jwtService->createAccessToken($user);
        $refreshToken = $this->refreshTokenService->create(
            user: $user,
            ip: $request->ip(),
            userAgent: $request->userAgent(),
            deviceName: $request->header('X-Device-Name'),
        );
        return [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => config('jwt.access_ttl') * 60,
        ];
    }
}
