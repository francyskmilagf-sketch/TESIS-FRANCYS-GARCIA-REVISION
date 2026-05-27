<?php

namespace App\Models\Actividades\Crucigrama;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrucigramaPalabra extends Model
{
    use HasFactory;

    protected $table = 'crucigrama_palabras';

    protected $fillable = [
        'crucigrama_id', 'palabra', 'pista', 'fila_inicio', 'col_inicio', 'direccion',
    ];

    public function crucigrama()
    {
        return $this->belongsTo(Crucigrama::class, 'crucigrama_id');
    }
}
