<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login dan buat token Sanctum.
     */
    public function login(LoginRequest $request)
    {
        $request->ensureIsNotRateLimited();

        $user = User::where('email', $request->input('email'))
            ->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            RateLimiter::hit($request->throttleKey(), 60);

            throw ValidationException::withMessages([
                'email' => ['Email atau kata sandi tidak valid.'],
            ]);
        }

        RateLimiter::clear($request->throttleKey());

        $tokenName = $request->tokenName();

        // TODO: Ganti abilities sesuai role (admin/user) bila sudah ada.
        $abilities = ['*'];

        $newToken = $user->createToken($tokenName, $abilities);

        return response()->json([
            'message' => 'Login berhasil',
            'token_type' => 'Bearer',
            'access_token' => $newToken->plainTextToken,
            'abilities' => $abilities,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}
