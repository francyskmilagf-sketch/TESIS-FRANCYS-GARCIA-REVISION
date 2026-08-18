<?php

namespace App\Models;

use App\Models\Autoevaluacion\Pregunta;
use Illuminate\Database\Eloquent\Model;

class OvaEvaluacion extends Model
{
    protected $table = 'ova_evaluacions';

    protected $fillable = ['ova_id', 'tipo', 'titulo'];

    public function ova()
    {
        return $this->belongsTo(Ova::class);
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class, 'ova_evaluacion_id');
    }
}
