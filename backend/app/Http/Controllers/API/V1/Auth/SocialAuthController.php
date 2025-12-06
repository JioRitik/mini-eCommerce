<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use App\Domain\Auth\Actions\{
    SocialLoginAction,
    IssueTokensAction
};
use App\Http\Requests\Auth\{
    SocialLoginRequest
};
use Illuminate\Http\{
    JsonResponse
};

class SocialAuthController extends Controller
{
    public function login(
        SocialLoginRequest $request,
        SocialLoginAction $socialLoginAction,
        IssueTokensAction $issueTokensAction
    ): JsonResponse {
        $user = $socialLoginAction->execute(
            $request->input('provider'),
            $request->input('id_token')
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
}
