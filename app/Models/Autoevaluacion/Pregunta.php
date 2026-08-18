<?php

namespace App\Models\Autoevaluacion;

use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    protected $fillable = ['autoevaluacion_id', 'ova_evaluacion_id', 'pregunta', 'tipo', 'explicacion', 'actividad_refuerzo_id'];

    public function opciones()
    {
        return $this->hasMany(Opcion::class, 'pregunta_id', 'id');
    }

    public function actividadRefuerzo()
    {
        return $this->belongsTo(\App\Models\Actividades\ActividadRefuerzo::class, 'actividad_refuerzo_id');
    }
}
