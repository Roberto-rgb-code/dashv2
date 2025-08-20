<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Api\{
    KpiController, SeriesController, CategoriaController, GeoController, CalidadController
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Estas rutas responden bajo el middleware "api" y el prefijo /api.
| (Laravel ya aplica ese middleware/prefijo automáticamente a este archivo.)
*/

/** KPIs y series */
Route::get('/kpis',              [KpiController::class, 'summary']);
Route::get('/series/prestamos',  [SeriesController::class, 'prestamosMensual']);
Route::get('/series/abonos',     [SeriesController::class, 'abonosMensual']);

/** Top categorías */
Route::get('/top/estatus',       [CategoriaController::class, 'topEstatus']);
Route::get('/top/promotoras',    [CategoriaController::class, 'topPromotoras']);

/** Geo */
Route::get('/geo/puntos',        [GeoController::class, 'puntosUsuarios']);   // puntos (lat/lng)
Route::get('/geo/choropleth',    [GeoController::class, 'choroplethEstado']); // agregación por estado (si tu controlador la implementa)

/** Calidad de datos */
Route::get('/calidad/nulos',     [CalidadController::class, 'nulosClave']);

/*
|--------------------------------------------------------------------------
| Utilidades (debug/health)
|--------------------------------------------------------------------------
*/

/** Health simple de la API */
Route::get('/health', fn () => response()->json(['ok' => true]));

/** Debug: devuelve todas las tablas y columnas del esquema actual */
Route::get('/__debug/schema', function () {
    $schema = request('schema', DB::getDatabaseName());

    $tables = DB::select("
        SELECT TABLE_NAME 
        FROM information_schema.TABLES 
        WHERE TABLE_SCHEMA = ?
        ORDER BY TABLE_NAME
    ", [$schema]);

    $out = [];
    foreach ($tables as $t) {
        $cols = DB::select("
            SELECT COLUMN_NAME, DATA_TYPE, COLUMN_TYPE 
            FROM information_schema.COLUMNS 
            WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
            ORDER BY ORDINAL_POSITION
        ", [$schema, $t->TABLE_NAME]);
        $out[$t->TABLE_NAME] = $cols;
    }

    return response()->json([
        'schema' => $schema,
        'tables' => $out,
    ]);
});
