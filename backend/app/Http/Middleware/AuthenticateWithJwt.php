<?php

namespace App\Http\Middleware;

use Symfony\Component\HttpFoundation\Response;
use Firebase\JWT\SignatureInvalidException;
use App\Domain\Auth\Services\JwtService;
use Firebase\JWT\ExpiredException;
use Illuminate\Http\JsonResponse;
use App\Domain\Auth\Models\User;
use Illuminate\Http\Request;
use Closure;

class AuthenticateWithJwt
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $this->getTokenFromRequest($request);
        if (! $token) {
            return $this->unauthorized('Missing Authorization header.');
        }
        try {
            $jwtService = new JwtService();
            $payload = $jwtService->decode($token);
        } catch (ExpiredException $e) {
            return $this->unauthorized('Token has expired.');
        } catch (SignatureInvalidException $e) {
            return $this->unauthorized('Invalid token signature.');
        } catch (\Throwable $e) {
            return $this->unauthorized('Invalid token.');
        }

        $userId = $payload->uid ?? null;

        if (! $userId) {
            return $this->unauthorized('Invalid token payload.');
        }

        $user = User::where('id', $userId)
            ->where('is_active', true)
            ->first();

        if (! $user) {
            return $this->unauthorized('User not found or inactive.');
        }

        // Attach user to the request
        auth()->setUser($user);
        return $next($request);
    }

     private function getTokenFromRequest(Request $request): ?string
    {
        $header = $request->header('Authorization');

        if (! $header || ! str_starts_with($header, 'Bearer ')) {
            return null;
        }

        return trim(substr($header, 7));
    }

    private function unauthorized(string $message): JsonResponse
    {
        return response()->json([
            'message' => $message,
        ], Response::HTTP_UNAUTHORIZED);
    }
}
