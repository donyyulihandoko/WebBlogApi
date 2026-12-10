<?php

namespace App\Services\Impl;

use App\Models\User;
use App\Repositories\AuthRepository;
use App\Services\AuthService;
use Override;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthServiceImpl implements AuthService
{
    public function __construct(private AuthRepository $authRepository)
    {
        //
    }

    #[Override]
    public function registerNewUser(array $data): User
    {
        $data = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password'])
        ];

        $user = $this->authRepository->create($data);
    
        return $user;

    }

    #[Override]
    public function createToken(User $user): string
    {
       return $user->createToken('api-token')->plainTextToken;
    }

    #[Override]
    public function loginUser(array $data): User
    {
        if(!Auth::attempt($data)){
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect']
            ]);
        }

         /**
         * @var User
         */
        $user = Auth::user();
        $user->tokens()->delete();

        return $user;
    }

    #[Override]
    public function logoutUser(User $user)
    {
        return $user->currentAccessToken()->delete;
    }
}
