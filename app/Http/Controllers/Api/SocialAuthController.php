<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class SocialAuthController extends Controller
{
    // Redirige vers Google
    public function redirect($provider)
    {
        return Socialite::driver($provider)->stateless()->redirect();
    }

    // Callback après authentification Google
    public function callback($provider)
    {
try {
    $socialUser = Socialite::driver($provider)->stateless()->user();
} catch (\Exception $e) {
    return response()->json([
        'error' => 'Authentification échouée',
        'message' => $e->getMessage()
    ], 401);
}

        // Trouve ou crée l'utilisateur
        $user = User::updateOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'name'        => $socialUser->getName(),
                'provider'    => $provider,
                'provider_id' => $socialUser->getId(),
                'password'    => bcrypt(\Illuminate\Support\Str::random(24)),
            ]
        );

        // Génère le token JWT
        $token = JWTAuth::fromUser($user);

        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
            'user'  => $user,
        ]);
    }
}