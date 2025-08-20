<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GeoController extends Controller
{
    // Puntos: usa latitud/longitud de tbl_datos_usuario
    public function puntosUsuarios(Request $r)
    {
        $limit = min($r->integer('limit', 5000), 20000);

        $rows = DB::table('tbl_datos_usuario')
            ->selectRaw("
                NULLIF(TRIM(latitud),'')   AS lat_str,
                NULLIF(TRIM(longitud),'')  AS lng_str,
                nombre, municipio, estado
            ")
            ->limit($limit)
            ->get();

        // parseo defensivo a float; descarta inválidos
        $out = [];
        foreach ($rows as $row) {
            $lat = is_numeric($row->lat_str) ? (float)$row->lat_str : null;
            $lng = is_numeric($row->lng_str) ? (float)$row->lng_str : null;
            if ($lat !== null && $lng !== null && abs($lat) <= 90 && abs($lng) <= 180) {
                $out[] = [
                    'lat' => $lat,
                    'lng' => $lng,
                    'nombre' => $row->nombre,
                    'municipio' => $row->municipio,
                    'estado' => $row->estado,
                ];
            }
        }
        return response()->json($out);
    }

    // Choropleth: conteo por estado
    public function choroplethEstado(Request $r)
    {
        $rows = DB::table('tbl_datos_usuario')
            ->selectRaw('estado, COUNT(*) AS n')
            ->whereNotNull('estado')
            ->groupBy('estado')
            ->orderByDesc('n')
            ->get();

        return response()->json($rows);
    }
}
