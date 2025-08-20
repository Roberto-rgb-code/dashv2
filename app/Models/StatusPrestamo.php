<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusPrestamo extends Model
{
    use HasFactory;

    protected $table = 'tbl_status_prestamo';
    protected $primaryKey = 'id_status_prestamo';
    public $timestamps = false;

    protected $fillable = [
        'status_prestamo',
        'descripcion',
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'id_status_prestamo', 'id_status_prestamo');
    }
}
