<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForoRespuesta extends Model
{
    protected $table = 'foro_respuestas';

    protected $fillable = [
        'tema_id',
        'user_id',
        'contenido',
    ];

    public function tema()
    {
        return $this->belongsTo(ForoTema::class, 'tema_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
