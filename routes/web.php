<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Rutas que devuelven vistas Blade o respuestas simples por HTTP.
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Healthchecks (útiles en puesta a punto)
|--------------------------------------------------------------------------
| /health/db -> debe responder {"ok": true} si la app puede conectar a la BD.
*/
Route::get('/health/db', function () {
    DB::connection()->getPdo(); // lanza excepción si falla
    return response()->json(['ok' => true]);
});

Route::get('/health/ping', fn () => response()->json(['pong' => true]));

/*
|--------------------------------------------------------------------------
| Utilidades locales (opcional)
|--------------------------------------------------------------------------
| Limpia cachés rápidamente en entorno local.
*/
if (app()->environment('local')) {
    Route::get('/_ops/cache-clear', function () {
        \Artisan::call('optimize:clear');
        return response()->json(['cleared' => true]);
    });
}
