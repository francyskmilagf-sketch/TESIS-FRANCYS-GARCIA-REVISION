<?php

namespace App\Models\Actividades\Memoria;

use Illuminate\Database\Eloquent\Model;

class MemoriaCarta extends Model
{
    protected $fillable = [
        'memoria_id',
        'contenido',
        'contenido_2',
        'pair_id',
    ];

    public function memoria()
    {
        return $this->belongsTo(Memoria::class, 'memoria_id');
    }
}
