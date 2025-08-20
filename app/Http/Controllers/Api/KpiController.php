<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KpiController extends Controller
{
    public function summary(Request $r)
    {
        try {
            $desde = $r->query('desde');
            $hasta = $r->query('hasta');

            $qPrestamos = DB::table('tbl_prestamos');
            if ($desde) $qPrestamos->whereDate('fecha_entrega_recurso', '>=', $desde);
            if ($hasta) $qPrestamos->whereDate('fecha_entrega_recurso', '<=', $hasta);

            $kpis = $qPrestamos
                ->selectRaw('COUNT(*) AS total_prestamos, COALESCE(SUM(cantidad),0) AS suma_prestamos')
                ->first();

            $qAbonos = DB::table('tbl_abonos');
            if ($desde) $qAbonos->whereDate('fecha_pago', '>=', $desde);
            if ($hasta) $qAbonos->whereDate('fecha_pago', '<=', $hasta);

            $sumaAbonos = (float) ($qAbonos->selectRaw('COALESCE(SUM(cantidad),0) AS suma')->value('suma') ?? 0);

            $promotoras = DB::table('tbl_prestamos')
                ->when($desde, fn($q)=>$q->whereDate('fecha_entrega_recurso','>=',$desde))
                ->when($hasta, fn($q)=>$q->whereDate('fecha_entrega_recurso','<=',$hasta))
                ->whereNotNull('id_promotora')
                ->distinct()
                ->count('id_promotora');

            return response()->json([
                'total_prestamos'    => (int) ($kpis->total_prestamos ?? 0),
                'suma_prestamos'     => (float) ($kpis->suma_prestamos ?? 0),
                'suma_abonos'        => $sumaAbonos,
                'promotoras_activas' => (int) $promotoras,
            ]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'total_prestamos' => 0,
                'suma_prestamos'  => 0,
                'suma_abonos'     => 0,
                'promotoras_activas' => 0,
                'error' => 'kpi_error',
            ], 200);
        }
    }
}
