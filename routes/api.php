<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UtilisateurController;

Route::prefix('v1')->group(function () {

    Route::apiResource('utilisateurs', UtilisateurController::class);

});
