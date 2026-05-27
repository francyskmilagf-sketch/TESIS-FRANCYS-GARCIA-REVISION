<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guia extends Model
{
    use HasFactory;

    protected $fillable = [
        'ova_id',
        'titulo',
        'descripcion',
        'objetivos',
        'material_apoyo',
    ];

    // 🔗 Relación inversa con OVA
    public function ova()
    {
        return $this->belongsTo(Ova::class);
    }
}
