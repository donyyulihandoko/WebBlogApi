<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Users\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{

    public function __construct(private AuthService $authService)
    {
        // 
    }

    public function register(RegisterRequest $request):JsonResponse
    {
        $user = $this->authService->registerNewUser($request->validated());
        $token = $this->authService->createToken($user);

        Log::info('Register Successfully', [
                'payload' => $request->except('password', 'password_confirmation'),
        ]);
            
        return response()->json([
                'message' => 'Register succesfully',
                'user' => new UserResource($user),
                'token' => $token
        ], 201);
       
    }

    public function login(LoginRequest $request)
    {
        $user = $this->authService->loginUser($request->only('email', 'password'));

        $token = $this->authService->createToken($user);

        Log::info("Login Successfully", [
            'payload' => $request->only('email')
        ]);

        return response()->json([
                'message' => 'Login succesfully',
                'user' => new UserResource($user),
                'token' => $token
            ]);

    }

    public function me(Request $request): JsonResponse
    {
        return (new UserResource($request->user()))->response()->setStatusCode(200);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logoutUser($request->user());

        return response()->json([
            'message' => 'Logout succesfully'
        ]);
    }
}
