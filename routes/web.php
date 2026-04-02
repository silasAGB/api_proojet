<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Utilisateur;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', function () {
    return view('login');
});



Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
});

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->user();

    // Cherche si l'utilisateur existe déjà, sinon le créer
    $utilisateur = Utilisateur::updateOrCreate(
        [
            'google_id' => $googleUser->getId(),
        ],
        [
            'nom'       => $googleUser->offsetGet('family_name') ?? $googleUser->getName(),
            'prenom'    => $googleUser->offsetGet('given_name') ?? $googleUser->getName(),
            'email'     => $googleUser->getEmail(),
            'avatar'    => $googleUser->getAvatar(),
            'password'  => null,
            'actif'     => true,
        ]
    );

    return response()->json([
        'status'  => true,
        'message' => 'Connexion Google réussie',
        'data'    => $utilisateur,
    ]);
});
