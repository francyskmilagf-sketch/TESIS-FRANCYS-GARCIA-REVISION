<?php

namespace App\Models\Autoevaluacion;

use Illuminate\Database\Eloquent\Model;

class Autoevaluacion extends Model
{
    protected $table = 'autoevaluacions'; // <- nombre real de tu tabla

    protected $fillable = ['leccion_id'];

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class, 'autoevaluacion_id', 'id'); // usa el nombre correcto
    }
}
