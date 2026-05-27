<?php

namespace App\Models\Autoevaluacion;

use Illuminate\Database\Eloquent\Model;

class Opcion extends Model
{
    // Nombre de la tabla
    protected $table = 'opciones';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'pregunta_id',
        'texto',
        'correcta',
    ];

    // Si tu tabla no tiene created_at / updated_at
    // public $timestamps = false; // Descomenta si no tienes timestamps

    /**
     * Relación inversa: cada opción pertenece a una pregunta
     */
    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class);
    }
}
