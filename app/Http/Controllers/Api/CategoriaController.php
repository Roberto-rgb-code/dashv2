<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoriaController extends Controller
{
    public function topEstatus(Request $r)
    {
        $lim = max(1, min((int)$r->query('n', 10), 50));

        $rows = DB::table('tbl_prestamos AS p')
            ->leftJoin('tbl_status_prestamo AS s','s.id_status_prestamo','=','p.id_status_prestamo')
            ->selectRaw("COALESCE(s.status_prestamo,'(sin estatus)') AS estatus, COUNT(*) AS n")
            ->groupByRaw("COALESCE(s.status_prestamo,'(sin estatus)')")
            ->orderByDesc('n')
            ->limit($lim)
            ->get();

        return response()->json([
            'labels' => $rows->pluck('estatus'),
            'data'   => $rows->pluck('n')->map(fn($v)=>(int)$v),
        ]);
    }

    public function topPromotoras(Request $r)
    {
        $lim = max(1, min((int)$r->query('n', 10), 50));

        $rows = DB::table('tbl_prestamos')
            ->selectRaw("COALESCE(id_promotora,0) AS promotora, COUNT(*) AS n")
            ->groupByRaw("COALESCE(id_promotora,0)")
            ->orderByDesc('n')
            ->limit($lim)
            ->get();

        return response()->json([
            'labels' => $rows->map(fn($x)=> (string)$x->promotora),
            'data'   => $rows->pluck('n')->map(fn($v)=>(int)$v),
        ]);
    }
}
