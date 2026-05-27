<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ova extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_modulo',
        'titulo',
        'descripcion',
        'profesor_id',
    ];

    public function lecciones()
    {
        return $this->hasMany(Leccion::class);
    }

    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'estudiante_ova', 'ova_id', 'user_id')
            ->withPivot('created_at', 'updated_at'); // agrega más campos si quieres
    }

    public function progreso($user_id)
    {
        $total = $this->lecciones()->count();

        if ($total === 0) {
            return 0;
        }

        $completadas = $this->lecciones()->whereHas('estudiantes', function ($q) use ($user_id) {
            $q->where('estudiante_leccion.user_id', $user_id)
                ->whereNotNull('estudiante_leccion.completed_at');
        })->count();

        return round(($completadas / $total) * 100);
    }

    public function guia()
    {
        return $this->hasOne(Guia::class);
    }

    public function profesor()
    {
        return $this->belongsTo(User::class, 'profesor_id');
    }
}
