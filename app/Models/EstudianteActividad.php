<?php

namespace App\Models;

use App\Models\Actividades\ActividadRefuerzo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstudianteActividad extends Model
{
    use HasFactory;

    protected $table = 'estudiante_actividad';

    protected $fillable = [
        'user_id',
        'actividad_refuerzo_id',
        'puntaje',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'puntaje' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actividadRefuerzo()
    {
        return $this->belongsTo(ActividadRefuerzo::class);
    }
}
