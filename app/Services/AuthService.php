<?php

namespace App\Services;

use App\Models\User;

interface AuthService
{
    public function registerNewUser(array $data):User;

    public function createToken(User $user): string;

    public function loginUser(array $data): User;

    public function logoutUser(User $user);
}
