<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abono extends Model
{
    use HasFactory;

    protected $table = 'tbl_abonos';
    protected $primaryKey = 'id_abono';   // <-- AJUSTA si aplica
    public $timestamps = false;

    protected $fillable = [
        'id_prestamo',
        'cantidad',
        'fecha_pago',
    ];

    protected $casts = [
        'cantidad'   => 'float',
        'fecha_pago' => 'datetime',
    ];

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'id_prestamo', 'id_prestamo');
    }
}
