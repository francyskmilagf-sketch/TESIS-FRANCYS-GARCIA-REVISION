<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OvaCredito extends Model
{
    use HasFactory;

    protected $fillable = [
        'ova_id',
        'anio_produccion',
        'derechos_reservados',
        'tesista',
        'asesor_academico',
        'asesor_contenido',
    ];

    public function ova()
    {
        return $this->belongsTo(Ova::class);
    }
}
