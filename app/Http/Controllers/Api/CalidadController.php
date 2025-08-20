<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CalidadController extends Controller
{
    public function nulosClave()
    {
        // Columnas clave típicas del esquema
        $cols = [
            ['tabla'=>'tbl_prestamos', 'col'=>'cantidad'],
            ['tabla'=>'tbl_prestamos', 'col'=>'id_status_prestamo'],
            ['tabla'=>'tbl_prestamos', 'col'=>'fecha_entrega_recurso'],
            ['tabla'=>'tbl_abonos',    'col'=>'cantidad'],
            ['tabla'=>'tbl_abonos',    'col'=>'fecha_pago'],
            ['tabla'=>'tbl_datos_usuario','col'=>'latitud'],
            ['tabla'=>'tbl_datos_usuario','col'=>'longitud'],
            ['tabla'=>'tbl_datos_usuario','col'=>'estado'],
            ['tabla'=>'tbl_datos_usuario','col'=>'municipio'],
        ];

        $out = [];
        foreach ($cols as $c) {
            $tabla = $c['tabla']; $col = $c['col'];
            // total
            $total = DB::table($tabla)->count();
            // nulos o vacíos
            $nulos = DB::table($tabla)->whereNull($col)->orWhere($col,'=','')->count();
            $out[] = [
                'tabla' => $tabla,
                'columna' => $col,
                'n_nulos' => $nulos,
                'total' => $total,
                'pct_nulos' => $total ? round(100*$nulos/$total,2) : null,
            ];
        }
        return response()->json($out);
    }
}
