<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AuthService
{
    public function __construct(protected UserRepository $userRepository) {}

    public function login(string $email, string $password): bool
    {
        $user = User::where('email', $email)->first();

        if ($user->status !== 'active') {
            return false;
        }
        return Auth::attempt(['email' => $email, 'password' => $password]);
    }

    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->userRepository->create($data);

        // Auth::login($user);

        // return $user;
    }

    public function logout(): void
    {
        Auth::logout();
    }
}
