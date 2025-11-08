<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Responces\ResponceController;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends ResponceController
{
    public function __construct(public readonly AuthService $authService) {}

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $result = $this->authService->register($validated);

        return $this->success($result, 201);
    }

    public function login(LoginRequest $request)
    {
        $validated = $request->validated();

        $result = $this->authService->login($validated);

        return $this->success($result, 200);
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());
        return $this->success('Logged out successfully', 200);
    }
}
