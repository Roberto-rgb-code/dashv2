<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotora extends Model
{
    use HasFactory;

    protected $table = 'tbl_promotoras';     // <-- AJUSTA si tu tabla tiene otro nombre
    protected $primaryKey = 'id_promotora';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        // otros campos...
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'id_promotora', 'id_promotora');
    }
}
