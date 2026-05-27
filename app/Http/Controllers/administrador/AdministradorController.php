<?php

namespace App\Http\Controllers\administrador;

use App\Http\Controllers\Controller;
use App\Models\Actividades\ActividadRefuerzo;
use App\Models\Leccion;
use App\Models\Notificacion;
use App\Models\Ova;
use App\Models\User;
use Illuminate\Http\Request;

class AdministradorController extends Controller
{
    // ===================== DASHBOARD =====================
    public function index()
    {
        $user = auth()->user();

        // Estadísticas generales
        $totalOvas = Ova::count();
        $totalLecciones = Leccion::count();
        $totalActividades = ActividadRefuerzo::count();
        $totalEstudiantes = User::where('role', 'estudiante')->count();
        $totalProfesores = User::where('role', 'profesor')->count();
        $promedioNotas = 0; // TODO: calcular desde estudiante_leccion

        // Últimas actividades
        $ultimasActividades = ActividadRefuerzo::latest()->take(5)->get();

        // Notificaciones
        $notificaciones = Notificacion::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'user',
            'totalOvas',
            'totalLecciones',
            'totalActividades',
            'totalEstudiantes',
            'totalProfesores',
            'promedioNotas',
            'ultimasActividades',
            'notificaciones'
        ));
    }

    // ===================== OVA MANAGEMENT =====================
    public function ovaIndex()
    {
        $ovas = Ova::with('lecciones')->latest()->paginate(10);

        return view('admin.ova.index', compact('ovas'));
    }

    public function create()
    {
        return view('admin.ova.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_modulo' => 'required|integer|min:1',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        Ova::create($request->only(['numero_modulo', 'titulo', 'descripcion']));

        return redirect()->route('admin.ova.index')
            ->with('success', 'OVA creado correctamente');
    }

    public function edit(Ova $ova)
    {
        return view('admin.ova.edit', compact('ova'));
    }

    public function update(Request $request, Ova $ova)
    {
        $request->validate([
            'numero_modulo' => 'required|integer|min:1',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $ova->update($request->only(['numero_modulo', 'titulo', 'descripcion']));

        return redirect()->route('admin.ova.index')
            ->with('success', 'OVA actualizado correctamente');
    }

    public function destroy(Ova $ova)
    {
        $ova->delete();

        return redirect()->route('admin.ova.index')
            ->with('success', 'OVA eliminado correctamente');
    }

    // ===================== USER MANAGEMENT =====================
    public function usersIndex()
    {
        $users = User::latest()->paginate(15);

        return view('admin.user.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.user.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:estudiante,profesor,administrador',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', 'Usuario creado correctamente');
    }

    public function editUser(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:estudiante,profesor,administrador',
        ]);

        $user->update($request->only(['name', 'email', 'role']));

        if ($request->filled('password')) {
            $request->validate(['password' => 'required|string|min:8|confirmed']);
            $user->update(['password' => bcrypt($request->password)]);
        }

        return redirect()->route('admin.user.index')
            ->with('success', 'Usuario actualizado correctamente');
    }

    public function destroyUser(User $user)
    {
        $user->delete();

        return redirect()->route('admin.user.index')
            ->with('success', 'Usuario eliminado correctamente');
    }

    // ===================== REPORTS =====================
    public function reportes()
    {
        // Vista simplificada - solo acceso a reportes (sin datos reales)
        return view('admin.reportes');
    }

    // ===================== PERFIL =====================
    public function editPerfil()
    {
        $user = auth()->user();

        return view('admin.perfil.edit', compact('user'));
    }

    public function updatePerfil(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->hasFile('avatar')) {
            $this->deleteOldAvatar($user);
            $this->storeAvatar($user, $request->file('avatar'));
        }

        $user->save();

        return redirect()->route('admin.perfil.edit')->with('success', 'Perfil actualizado correctamente');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! \Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual no es correcta']);
        }

        $user->password = \Hash::make($validated['password']);
        $user->save();

        return redirect()->route('admin.perfil.edit')->with('success', 'Contraseña actualizada correctamente');
    }

    private function deleteOldAvatar($user): void
    {
        if ($user->profile_photo_path && \Storage::disk('public')->exists($user->profile_photo_path)) {
            \Storage::disk('public')->delete($user->profile_photo_path);
        }
    }

    private function storeAvatar($user, $file): void
    {
        $filename = 'avatar-'.$user->id.'-'.time().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('avatars', $filename, 'public');
        $user->profile_photo_path = $path;
    }
}
