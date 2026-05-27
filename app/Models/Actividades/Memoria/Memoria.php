<?php

namespace App\Models\Actividades\Memoria;

use App\Models\Actividades\ActividadRefuerzo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Memoria extends Model
{
    use HasFactory;

    protected $table = 'memorias';

    protected $fillable = [
        'actividad_refuerzo_id',
        'filas',
        'columnas',
    ];

    public function actividad()
    {
        return $this->belongsTo(ActividadRefuerzo::class, 'actividad_refuerzo_id');
    }

    public function cartas()
    {
        return $this->hasMany(MemoriaCarta::class, 'memoria_id');
    }
}
