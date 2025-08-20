<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;

    protected $table = 'tbl_prestamos';
    protected $primaryKey = 'id_prestamo';   // <-- AJUSTA si tu PK es distinto o es 'id'
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_promotora',
        'id_status_prestamo',
        'cantidad',
        'fecha_entrega_recurso',
        'fecha_solicitud',
    ];

    protected $casts = [
        'cantidad' => 'float',
        'fecha_entrega_recurso' => 'datetime',
        'fecha_solicitud'       => 'datetime',
    ];

    // Relaciones
    public function status()
    {
        return $this->belongsTo(StatusPrestamo::class, 'id_status_prestamo', 'id_status_prestamo');
    }

    public function abonos()
    {
        return $this->hasMany(Abono::class, 'id_prestamo', 'id_prestamo');
    }

    public function usuario()
    {
        return $this->belongsTo(DatoUsuario::class, 'id_usuario', 'id_usuario');
    }

    public function promotora()
    {
        return $this->belongsTo(Promotora::class, 'id_promotora', 'id_promotora');
    }
}
