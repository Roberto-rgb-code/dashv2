<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatoUsuario extends Model
{
    use HasFactory;

    protected $table = 'tbl_datos_usuario';
    protected $primaryKey = 'id_usuario';  // <-- AJUSTA si tu PK real es otro
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'estado',
        'municipio',
        'latitud',
        'longitud',
        // ... agrega los campos que uses
    ];

    protected $casts = [
        'latitud'  => 'float',
        'longitud' => 'float',
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'id_usuario', 'id_usuario');
    }
}
