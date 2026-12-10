<?php

namespace App\Repositories;

use App\Models\User;

interface AuthRepository
{
    public function create(array $data):User;

    public function show(User $user):User;

    public  function delete(User $user):bool;
}
