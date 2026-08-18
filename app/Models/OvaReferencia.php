<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OvaReferencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'ova_id',
        'tipo_fuente',
        'referencia_apa',
    ];

    public function ova()
    {
        return $this->belongsTo(Ova::class);
    }
}
