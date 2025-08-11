<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function create(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function getIdAndNameOnly()
    {
        return User::select('id', 'name')->where('status', 'active')->get();
    }


    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    public function updateStatus(User $user, array $data): bool
    {
        return $user->update($data);
    }

    
}
