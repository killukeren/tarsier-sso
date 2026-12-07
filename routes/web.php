<?php

use Illuminate\Support\Facades\Route;
use TarsierSso\Http\Controllers\PasskeyController;
use TarsierSso\Http\Controllers\SsoWebController;

Route::middleware('web')->group(function () {
    Route::get('/login', [SsoWebController::class, 'showLogin'])->name('login');
    Route::post('/login', [SsoWebController::class, 'login']);
    Route::get('/oauth/authorize', [SsoWebController::class, 'authorize'])->name('oauth.authorize');
    Route::get('/sessions', [SsoWebController::class, 'sessions'])->name('sso.sessions');
    Route::post('/sessions/revoke-all', [SsoWebController::class, 'revokeAll'])->name('sso.sessions.revoke-all');

    Route::prefix('webauthn')->group(function () {
        Route::post('/register/options', [PasskeyController::class, 'registerOptions']);
        Route::post('/register/verify', [PasskeyController::class, 'registerVerify']);
        Route::post('/login/options', [PasskeyController::class, 'loginOptions']);
        Route::post('/login/verify', [PasskeyController::class, 'loginVerify']);
    });
});
