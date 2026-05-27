<?php

namespace App\Models;

use App\Models\Actividades\ActividadRefuerzo;
use App\Models\Autoevaluacion\Autoevaluacion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leccion extends Model
{
    use HasFactory;

    protected $table = 'leccions';

    protected $fillable = [
        'ova_id',
        'titulo',
        'objetivo',
        'introduccion',
        'refuerzo',
        'bloques',
        'autoevaluacion', // este campo puede mantenerse si quieres guardar JSON u otra info
    ];

    protected $casts = [
        'bloques' => 'array',
        'refuerzo' => 'array', // esto es clave
    ];

    // Relaciones
    public function ova()
    {
        return $this->belongsTo(Ova::class);
    }

    public function estudiantes()
    {
        return $this->belongsToMany(User::class, 'estudiante_leccion')
            ->withPivot('completed_at', 'nota')
            ->withTimestamps();
    }

    public function escenarios()
    {
        return $this->hasMany(Escenario::class);
    }

    public function actividadesRefuerzo()
    {
        return $this->hasMany(ActividadRefuerzo::class, 'leccion_id');
    }

    // RELACIÓN NUEVA: Autoevaluación
    public function autoevaluacionRelacion()
    {
        return $this->hasOne(Autoevaluacion::class, 'leccion_id', 'id');
    }
}
