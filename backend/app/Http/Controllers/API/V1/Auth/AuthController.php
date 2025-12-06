<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Domain\Auth\Actions\{
    LoginUserAction,
    RegisterUserAction,
    IssueTokensAction
};
use App\Http\Requests\Auth\{
    RegisterRequest,
    LoginRequest
};
use Illuminate\Http\{
    Request,
    JsonResponse
};
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function register(
        RegisterRequest $request,
        RegisterUserAction $registerUserAction,
        IssueTokensAction $issueTokensAction
    ): JsonResponse {
        $user = $registerUserAction->execute($request->validated());

        $tokens = $issueTokensAction->execute($user, $request);

        return response()->json([
            'user' => [
                'id' => $user->uuid,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'tokens' => $tokens,
        ], 201);
    }

     public function login(
        LoginRequest $request,
        LoginUserAction $loginUserAction,
        IssueTokensAction $issueTokensAction
    ): JsonResponse {
        $user = $loginUserAction->execute(
            $request->input('email'),
            $request->input('password')
        );

        $tokens = $issueTokensAction->execute($user, $request);

        return response()->json([
            'user' => [
                'id' => $user->uuid,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'tokens' => $tokens,
        ]);
    }
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        return response()->json([
            'id' => $user->uuid,
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        // Option A: revoke a specific refresh token (client sends it)
        // Option B: revoke all refresh tokens for user (force logout from everywhere)

        $user->refreshTokens()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    public function checkApi(){
        return response()->json(['message' => 'Working'],200);
    }
}
