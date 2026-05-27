<?php

namespace App\Models\Actividades\SopaDeLetras;

use App\Models\Actividades\ActividadRefuerzo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopaDeLetras extends Model
{
    use HasFactory;

    protected $table = 'sopas_de_letras';

    protected $fillable = ['actividad_id', 'filas', 'columnas', 'mostrar_lista_palabras'];

    public function actividad()
    {
        return $this->belongsTo(ActividadRefuerzo::class, 'actividad_id');
    }

    public function palabras()
    {
        return $this->hasMany(SopaPalabra::class, 'sopa_id');
    }
}
