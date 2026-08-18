<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OvaEvaluacionResultado extends Model
{
    protected $table = 'ova_evaluacion_resultados';

    protected $fillable = ['user_id', 'ova_evaluacion_id', 'puntaje', 'total', 'fecha'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function evaluacion()
    {
        return $this->belongsTo(OvaEvaluacion::class, 'ova_evaluacion_id');
    }
}
