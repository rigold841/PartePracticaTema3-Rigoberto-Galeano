<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\LocalidadController;

/*
|--------------------------------------------------------------------------
| API Routes - Eventos App
|--------------------------------------------------------------------------
*/

// Localidades
Route::get('/localidades', [LocalidadController::class, 'index']);
Route::post('/localidades', [LocalidadController::class, 'store']);

// Eventos - CRUD completo
Route::apiResource('eventos', EventoController::class);
