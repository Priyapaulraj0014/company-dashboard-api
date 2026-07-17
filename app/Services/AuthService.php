<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login(array $data): ?array
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return null;
        }

        // Delete old tokens and create fresh one
        $user->tokens()->delete();
        $token = $user->createToken('dashboard-token')->plainTextToken;

        // Update last login
        $user->update(['last_login_at' => now()]);

        activity()
            ->causedBy($user)
            ->log('User logged in');

        return ['user' => $user, 'token' => $token];
    }

    public function register(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        // Assign default role
        $user->assignRole('employee');

        $token = $user->createToken('dashboard-token')->plainTextToken;

        activity()
            ->causedBy($user)
            ->log('New user registered');

        return ['user' => $user, 'token' => $token];
    }
}