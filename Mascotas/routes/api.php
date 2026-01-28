<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IpFiltro;
use App\Http\Controllers\DulceController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->
    middleware(IpFiltro::class)
    ->group(function () {
        Route::apiResource('dulces', DulceController::class);
    });