<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SPA
|--------------------------------------------------------------------------
| Todas las rutas apuntan al blade que monta la app Vue.
*/

Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*');
