<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Inventory Backend API',
        'version' => '1.0.0',
        'endpoints' => [
            'POST /api/auth/login' => 'Login to the system',
            'POST /api/auth/logout' => 'Logout (requires authentication)',
            'GET /api/auth/me' => 'Get current user data (requires authentication)',
            'POST /api/auth/forgot-password' => 'Request password reset',
            'POST /api/auth/reset-password' => 'Reset password with token',
            'GET /api/languages' => 'Get all languages',
            'GET /api/languages/{code}/translations' => 'Get translations for a language',
        ]
    ]);
});

