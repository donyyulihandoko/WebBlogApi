<?php

namespace App\Repositories\Impl;

use App\Models\User;
use App\Repositories\AuthRepository;
use Override;

class AuthRepositoryImpl implements AuthRepository
{

    #[Override]
    public function create(array $data): User
    {
        return User::create($data);
    }

    #[Override]
    public function show(User $user): User
    {
        throw new \Exception('Not implemented');
    }

    #[Override]
    public function delete(User $user): bool
    {
        throw new \Exception('Not implemented');
    }
   
}
