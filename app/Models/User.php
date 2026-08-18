<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'estado',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function ovas(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\Ova::class, 'estudiante_ova', 'user_id', 'ova_id')
            ->withPivot('created_at', 'updated_at');
    }

    public function lecciones()
    {
        return $this->belongsToMany(Leccion::class, 'estudiante_leccion')
            ->withPivot('completed_at', 'nota')
            ->withTimestamps();
    }

    public function actividadesCompletadas()
    {
        return $this->hasMany(EstudianteActividad::class, 'user_id');
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class, 'user_id');
    }

    public function ovassComoProfesor()
    {
        return $this->hasMany(Ova::class, 'profesor_id');
    }

    public function profesorProfile()
    {
        return $this->hasOne(ProfesorProfile::class);
    }

    public function nota($ova_id)
    {
        $ova = $this->ovas()->find($ova_id);

        return $ova ? $ova->pivot->nota ?? null : null;
    }

    /**
     * Check if user has the given role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'administrador';
    }

    /**
     * Check if user is a profesor.
     */
    public function isProfesor(): bool
    {
        return $this->role === 'profesor';
    }

    /**
     * Check if user is an estudiante.
     */
    public function isEstudiante(): bool
    {
        return $this->role === 'estudiante';
    }

    public function foroTemas()
    {
        return $this->hasMany(ForoTema::class);
    }

    public function foroRespuestas()
    {
        return $this->hasMany(ForoRespuesta::class);
    }

    public function archivosRepositorio()
    {
        return $this->hasMany(RepositorioArchivo::class, 'user_id');
    }
}
