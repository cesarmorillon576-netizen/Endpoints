<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IpFiltro;
use App\Http\Controllers\DulceController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::prefix('v1')->
    middleware([IpFiltro::class, 'auth:sanctum'])
    ->group(function () {
        Route::apiResource('dulces', DulceController::class);
    });

Route::get('porfavor', [DulceController::class, 'funciona']);
