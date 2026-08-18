<?php

namespace App\Models;

use App\Models\Actividades\ActividadRefuerzo;
use App\Models\OvaEvaluacionResultado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class Ova extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_modulo',
        'titulo',
        'proposito',
        'descripcion',
        'profesor_id',
        'carrera',
        'programa_academico',
        'nombre_asignatura',
        'codigo_asignatura',
        'semestre',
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

    public function progresoReal($userId)
    {
        $lecciones = $this->lecciones()->with('actividadesRefuerzo')->get();
        $totalLecciones = $lecciones->count();

        if ($totalLecciones === 0) {
            return 0;
        }

        // 1. Pre-test (10%)
        $preTest = 0;
        $preEvaluacion = $this->evaluaciones()->where('tipo', 'pre')->first();
        if ($preEvaluacion) {
            $preResultado = OvaEvaluacionResultado::where('user_id', $userId)
                ->where('ova_evaluacion_id', $preEvaluacion->id)
                ->first();
            if ($preResultado) {
                $preTest = 10;
            }
        }

        // 2. Lecciones (70%) — completas solo si TODAS sus actividades tienen intento
        $leccionesCompletas = 0;
        foreach ($lecciones as $leccion) {
            $actividades = $leccion->actividadesRefuerzo;
            if ($actividades->isEmpty()) {
                $leccionesCompletas++;
                continue;
            }
            $ids = $actividades->pluck('id');
            $hechas = DB::table('estudiante_actividad')
                ->where('user_id', $userId)
                ->whereIn('actividad_refuerzo_id', $ids)
                ->whereNotNull('completed_at')
                ->count();
            if ($hechas >= $actividades->count()) {
                $leccionesCompletas++;
            }
        }
        $leccionesPct = $totalLecciones > 0 ? ($leccionesCompletas / $totalLecciones) * 70 : 0;

        // 3. Post-test (10%)
        $postTest = 0;
        $postEvaluacion = $this->evaluaciones()->where('tipo', 'post')->first();
        if ($postEvaluacion) {
            $postResultado = OvaEvaluacionResultado::where('user_id', $userId)
                ->where('ova_evaluacion_id', $postEvaluacion->id)
                ->first();
            if ($postResultado) {
                $postTest = 10;
            }
        }

        // 4. Materiales (10%) — 0 hasta tener tracking
        $materiales = 0;

        return round($preTest + $leccionesPct + $postTest + $materiales);
    }

    public function desgloseProgreso($userId)
    {
        $lecciones = $this->lecciones()->with('actividadesRefuerzo')->get();
        $totalLecciones = $lecciones->count();

        $leccionesCompletas = 0;
        $detalleLecciones = [];
        foreach ($lecciones as $leccion) {
            $actividades = $leccion->actividadesRefuerzo;
            if ($actividades->isEmpty()) {
                $leccionesCompletas++;
                $detalleLecciones[] = ['titulo' => $leccion->titulo, 'completa' => true];
                continue;
            }
            $ids = $actividades->pluck('id');
            $hechas = DB::table('estudiante_actividad')
                ->where('user_id', $userId)
                ->whereIn('actividad_refuerzo_id', $ids)
                ->whereNotNull('completed_at')
                ->count();
            $completa = $hechas >= $actividades->count();
            if ($completa) $leccionesCompletas++;
            $detalleLecciones[] = [
                'titulo' => $leccion->titulo,
                'completa' => $completa,
                'actividades_total' => $actividades->count(),
                'actividades_hechas' => $hechas,
            ];
        }

        $totalActividades = ActividadRefuerzo::whereIn('leccion_id', $lecciones->pluck('id'))->count();
        $actividadesHechas = DB::table('estudiante_actividad')
            ->where('user_id', $userId)
            ->whereIn('actividad_refuerzo_id', function ($q) use ($lecciones) {
                $q->select('id')->from('actividades_refuerzo')->whereIn('leccion_id', $lecciones->pluck('id'));
            })
            ->whereNotNull('completed_at')
            ->count();

        $preTestCompletado = false;
        $preEvaluacion = $this->evaluaciones()->where('tipo', 'pre')->first();
        if ($preEvaluacion) {
            $preTestCompletado = OvaEvaluacionResultado::where('user_id', $userId)
                ->where('ova_evaluacion_id', $preEvaluacion->id)->exists();
        }

        $postTestCompletado = false;
        $postEvaluacion = $this->evaluaciones()->where('tipo', 'post')->first();
        if ($postEvaluacion) {
            $postTestCompletado = OvaEvaluacionResultado::where('user_id', $userId)
                ->where('ova_evaluacion_id', $postEvaluacion->id)->exists();
        }

        return [
            'pre_test' => $preTestCompletado ? 10 : 0,
            'post_test' => $postTestCompletado ? 10 : 0,
            'pre_test_completado' => $preTestCompletado,
            'post_test_completado' => $postTestCompletado,
            'lecciones_completas' => $leccionesCompletas,
            'total_lecciones' => $totalLecciones,
            'lecciones_pct' => $totalLecciones > 0 ? round(($leccionesCompletas / $totalLecciones) * 70) : 0,
            'actividades_hechas' => $actividadesHechas,
            'total_actividades' => $totalActividades,
            'materiales' => 0,
            'detalle_lecciones' => $detalleLecciones,
        ];
    }

    public function guia()
    {
        return $this->hasOne(Guia::class);
    }

    public function profesor()
    {
        return $this->belongsTo(User::class, 'profesor_id');
    }

    public function glosarioTerminos()
    {
        return $this->hasMany(GlosarioTermino::class);
    }

    public function enlacesWeb()
    {
        return $this->hasMany(OvaEnlaceWeb::class);
    }

    public function referencias()
    {
        return $this->hasMany(OvaReferencia::class);
    }

    public function creditos()
    {
        return $this->hasOne(OvaCredito::class);
    }

    public function foroTemas()
    {
        return $this->hasMany(ForoTema::class);
    }

    public function evaluaciones()
    {
        return $this->hasMany(OvaEvaluacion::class);
    }
}
