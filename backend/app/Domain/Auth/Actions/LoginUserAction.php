<?php

namespace App\Domain\Auth\Actions;

use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use App\Domain\Auth\Models\User;

class LoginUserAction
{
    public function execute(string $email, string $password): User
    {
        $user = User::where('email', $email)
            ->where('is_active', true)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        return $user;
    }
}
