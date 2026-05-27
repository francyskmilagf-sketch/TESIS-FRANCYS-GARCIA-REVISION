<?php

namespace App\Models\Actividades\DragDrop;

use App\Models\Actividades\ActividadRefuerzo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DragDropItem extends Model
{
    use HasFactory;

    protected $table = 'dragdrop_items';

    protected $casts = [
        'zonas' => 'array', // El campo 'zonas' debería ser un array
    ];

    protected $fillable = [
        'actividad_refuerzo_id',
        'texto',
        'zona',
        'imagen',
        'orden',
    ];

    // Relación con la actividad de refuerzo
    public function actividadRefuerzo()
    {
        return $this->belongsTo(ActividadRefuerzo::class, 'actividad_refuerzo_id');
    }
}
