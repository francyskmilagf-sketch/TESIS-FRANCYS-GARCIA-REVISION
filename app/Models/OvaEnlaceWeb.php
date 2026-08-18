<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OvaEnlaceWeb extends Model
{
    use HasFactory;

    protected $table = 'ova_enlaces_web';

    protected $fillable = [
        'ova_id',
        'titulo',
        'url',
        'descripcion',
    ];

    public function ova()
    {
        return $this->belongsTo(Ova::class);
    }
}
