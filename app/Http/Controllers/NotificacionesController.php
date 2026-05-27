<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;

class NotificacionesController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Marcar todas las notificaciones como leídas
        Notificacion::where('user_id', $user->id)
            ->where('leida', false)
            ->update(['leida' => true]);

        // Obtener notificaciones actualizadas
        $notificaciones = Notificacion::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notificaciones.index', compact('notificaciones'));
    }
}
