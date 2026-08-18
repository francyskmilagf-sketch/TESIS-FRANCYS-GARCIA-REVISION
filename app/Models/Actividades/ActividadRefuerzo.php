<?php

namespace App\Models\Actividades;

use App\Models\Actividades\Crucigrama\Crucigrama;
use App\Models\Actividades\DragDrop\DragDropItem;
use App\Models\Actividades\SopaDeLetras\SopaDeLetras;
use App\Models\Leccion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadRefuerzo extends Model
{
    use HasFactory;

    protected $table = 'actividades_refuerzo'; // especificamos la tabla

    protected $fillable = [
        'leccion_id',      // relación con la lección
        'titulo',          // nombre de la actividad
        'subtipo',         // dragdrop, sopa_letras, quiz, etc.
        'instrucciones',   // texto de instrucciones de la actividad
    ];

    // Si quieres seguir guardando datos adicionales en JSON
    protected $casts = [
        'zonas' => 'array',
    ];

    // Relación con la lección
    public function leccion()
    {
        return $this->belongsTo(Leccion::class, 'leccion_id');
    }

    // Relación con los elementos de Drag & Drop
    public function dragdropItems()
    {
        return $this->hasMany(DragDropItem::class, 'actividad_refuerzo_id')->orderBy('orden');
    }

    // Relación con los elementos de Crucigrama
    public function crucigrama()
    {
        return $this->hasOne(Crucigrama::class, 'actividad_refuerzo_id');
    }

    public function sopaDeLetras()
    {
        return $this->hasOne(SopaDeLetras::class, 'actividad_id');
    }

    public function memoria()
    {
        return $this->hasOne(\App\Models\Actividades\Memoria\Memoria::class, 'actividad_refuerzo_id');
    }

    public function cartas()
    {
        return $this->hasMany(\App\Models\Actividades\Memoria\MemoriaCarta::class, 'actividad_refuerzo_id');
    }

    public function preguntas()
    {
        return $this->hasMany(\App\Models\Autoevaluacion\Pregunta::class, 'actividad_refuerzo_id');
    }

    public function estudiantes()
    {
        return $this->hasMany(\App\Models\EstudianteActividad::class, 'actividad_refuerzo_id');
    }
}
