<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfesorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'carrera',
        'programa_academico',
        'nombre_asignatura',
        'codigo_asignatura',
        'semestre',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
