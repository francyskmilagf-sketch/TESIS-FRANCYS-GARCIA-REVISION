<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForoTema extends Model
{
    protected $table = 'foro_temas';

    protected $fillable = [
        'user_id',
        'ova_id',
        'titulo',
        'contenido',
        'conclusion',
        'cerrado',
    ];

    protected $casts = [
        'cerrado' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ova()
    {
        return $this->belongsTo(Ova::class);
    }

    public function respuestas()
    {
        return $this->hasMany(ForoRespuesta::class, 'tema_id');
    }
}
