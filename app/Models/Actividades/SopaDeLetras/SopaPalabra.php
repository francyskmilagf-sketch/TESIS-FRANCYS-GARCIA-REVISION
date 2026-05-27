<?php

namespace App\Models\Actividades\SopaDeLetras;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopaPalabra extends Model
{
    use HasFactory;

    protected $table = 'sopa_palabras';

    protected $fillable = ['sopa_id', 'palabra', 'direccion', 'fila_inicio', 'columna_inicio'];

    public function sopa()
    {
        return $this->belongsTo(SopaDeLetras::class, 'sopa_id');
    }
}
