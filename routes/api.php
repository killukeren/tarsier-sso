<?php

use Illuminate\Support\Facades\Route;
use TarsierSso\Http\Controllers\OAuthApiController;

Route::prefix(config('tarsier.routes.prefix', 'api/oauth'))->middleware('api')->group(function () {
    Route::post('/par', [OAuthApiController::class, 'par']);
    Route::post('/token', [OAuthApiController::class, 'token']);
    Route::post('/introspect', [OAuthApiController::class, 'introspect']);
    Route::post('/revoke', [OAuthApiController::class, 'revoke']);
    Route::get('/userinfo', [OAuthApiController::class, 'userinfo']);
});
