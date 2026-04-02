<?php

use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes OAuth Socialite
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback']);

// Routes protégées par JWT
Route::middleware('auth:api')->group(function () {
    Route::get('/user', fn() => response()->json(auth()->user()));
    Route::post('/logout', function () {
        auth()->logout();
        return response()->json(['message' => 'Déconnecté avec succès']);
    });
    Route::post('/refresh', function () {
        return response()->json([
            'token' => auth()->refresh(),
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
        ]);
    });
});