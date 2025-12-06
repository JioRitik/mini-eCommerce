<?php

namespace App\Domain\Auth\Actions;

use Illuminate\Support\Facades\Hash;
use App\Domain\Auth\Models\User;

class RegisterUserAction
{
    public function execute(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);
    }
}
