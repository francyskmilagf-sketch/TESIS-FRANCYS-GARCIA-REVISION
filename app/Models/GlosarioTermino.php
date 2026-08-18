<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlosarioTermino extends Model
{
    use HasFactory;

    protected $fillable = [
        'ova_id',
        'termino',
        'definicion',
    ];

    public function ova()
    {
        return $this->belongsTo(Ova::class);
    }
}
