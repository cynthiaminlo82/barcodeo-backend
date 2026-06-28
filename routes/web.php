<?php

use Illuminate\Support\Facades\Route;

// Page d'accueil simple
Route::get('/', function () {
    return response()->json([
        'application' => 'GestionCodes API',
        'version'     => '1.0.0',
        'status'      => 'En ligne ✅',
        'documentation' => url('/docs/api'),
        'endpoints'   => [
            'login'      => url('/api/auth/login'),
            'produits'   => url('/api/produits'),
            'categories' => url('/api/categories'),
        ],
    ]);
});
