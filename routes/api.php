<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MascotasController;
use App\Http\Middleware\IpFilterMiddleware;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/microservices', [MascotasController::class, 'microServices']);
Route::apiResource('mascotas', MascotasController::class);//->middleware([IpFilterMiddleware::class]);
