<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SeriesController extends Controller
{
    public function prestamosMensual(Request $r)
    {
        $desde = $r->query('desde');
        $hasta = $r->query('hasta');

        $rows = DB::table('tbl_prestamos')
            ->when($desde, fn($q)=>$q->whereDate('fecha_entrega_recurso','>=',$desde))
            ->when($hasta, fn($q)=>$q->whereDate('fecha_entrega_recurso','<=',$hasta))
            ->selectRaw("DATE_FORMAT(fecha_entrega_recurso, '%Y-%m') AS ym, COUNT(*) AS n")
            ->groupByRaw("DATE_FORMAT(fecha_entrega_recurso, '%Y-%m')")
            ->orderByRaw("DATE_FORMAT(fecha_entrega_recurso, '%Y-%m')")
            ->get();

        return response()->json([
            'labels' => $rows->pluck('ym'),
            'data'   => $rows->pluck('n')->map(fn($v)=>(int)$v),
        ]);
    }

    public function abonosMensual(Request $r)
    {
        $desde = $r->query('desde');
        $hasta = $r->query('hasta');

        $rows = DB::table('tbl_abonos')
            ->when($desde, fn($q)=>$q->whereDate('fecha_pago','>=',$desde))
            ->when($hasta, fn($q)=>$q->whereDate('fecha_pago','<=',$hasta))
            ->selectRaw("DATE_FORMAT(fecha_pago, '%Y-%m') AS ym, COALESCE(SUM(cantidad),0) AS monto")
            ->groupByRaw("DATE_FORMAT(fecha_pago, '%Y-%m')")
            ->orderByRaw("DATE_FORMAT(fecha_pago, '%Y-%m')")
            ->get();

        return response()->json([
            'labels' => $rows->pluck('ym'),
            'data'   => $rows->pluck('monto')->map(fn($v)=>(float)$v),
        ]);
    }
}
