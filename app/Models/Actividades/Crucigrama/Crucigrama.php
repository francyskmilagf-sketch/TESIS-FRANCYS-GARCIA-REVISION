<?php

namespace App\Models\Actividades\Crucigrama;

use App\Models\Actividades\ActividadRefuerzo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Crucigrama extends Model
{
    use HasFactory;

    protected $table = 'crucigramas';

    protected $fillable = ['actividad_refuerzo_id', 'filas', 'columnas'];

    // Relación inversa hacia la actividad
    public function actividad()
    {
        return $this->belongsTo(ActividadRefuerzo::class, 'actividad_refuerzo_id');
    }

    // Relación con las palabras del crucigrama
    public function palabras()
    {
        return $this->hasMany(CrucigramaPalabra::class, 'crucigrama_id');
    }

    // Método para obtener el estado actual de la cuadrícula
    public function getGridState()
    {
        $gridState = array_fill(0, $this->filas, array_fill(0, $this->columnas, '#'));

        // Llenar el grid con las palabras existentes
        foreach ($this->palabras as $palabra) {
            for ($i = 0; $i < strlen($palabra->palabra); $i++) {
                $r = $palabra->fila_inicio + ($palabra->direccion === 'vertical' ? $i : 0);
                $c = $palabra->col_inicio + ($palabra->direccion === 'horizontal' ? $i : 0);
                $gridState[$r][$c] = strtoupper($palabra->palabra[$i]);
            }
        }

        return $gridState;
    }

    // Método para verificar si una palabra cabe en el crucigrama
    public function canPlaceWord($word, $direction, $row, $col)
    {
        $gridState = $this->getGridState();  // Estado actual del crucigrama
        $rows = $this->filas;
        $cols = $this->columnas;

        // Verifica si la palabra cabe en la cuadrícula
        for ($i = 0; $i < strlen($word); $i++) {
            $r = $row + ($direction === 'V' ? $i : 0);
            $c = $col + ($direction === 'H' ? $i : 0);

            // Si la celda está fuera de los límites o ya está ocupada, no puede colocarse
            if ($r < 0 || $r >= $rows || $c < 0 || $c >= $cols || $gridState[$r][$c] !== '#') {
                return false;
            }
        }

        return true;
    }
}
