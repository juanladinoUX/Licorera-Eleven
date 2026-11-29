<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ElevenUserValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function create() { return view('admin.users.form', ['user' => new User()]); }
    public function edit(User $user) { return view('admin.users.form', compact('user')); }

    private function validated(Request $request, ?User $user = null): array
    {
        app()->setLocale('es');
        $emailRules = [];
        // El SQL histórico contiene algunos correos repetidos. No impedimos editar
        // esos registros mientras el correo permanezca igual.
        if (!$user?->exists || strcasecmp((string) $request->input('Correo'), (string) $user->Correo) !== 0) {
            $emailRules[] = Rule::unique('usuario', 'Correo');
        }
        return $request->validate([
            'Nombre' => ElevenUserValidation::nombre(),
            'Apellido' => ElevenUserValidation::nombre(),
            'N_Documento' => ElevenUserValidation::documento(),
            'Correo' => array_merge(['required','email','max:50'], $emailRules),
            'Direccion' => ElevenUserValidation::direccion(),
            'Rol_User' => ['required',Rule::in(['Admin','Cliente'])],
            'estado' => ['required',Rule::in(['0','1'])],
            'password' => [$user?->exists ? 'nullable' : 'required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);
    }

    public function store(Request $request)
    {
        $v = $this->validated($request);
        $v['Contrasena'] = Hash::make($v['password']);
        unset($v['password'], $v['password_confirmation']);
        User::create($v);
        return redirect()->route('admin.dashboard', ['panel'=>'usuarios'])->with('success', 'Usuario creado correctamente.');
    }

    private function ensureNotLastAdmin(User $user, array $v): void
    {
        if (!$user->isAdmin()) return;
        $losesAccess = ($v['Rol_User'] ?? $user->Rol_User) !== 'Admin' || !(bool) ($v['estado'] ?? $user->estado);
        if ($losesAccess && User::where('Rol_User','Admin')->where('estado',1)->count() <= 1) {
            abort(422, 'Debe existir al menos un administrador activo.');
        }
    }

    public function update(Request $request, User $user)
    {
        $v = $this->validated($request, $user);
        $this->ensureNotLastAdmin($user, $v);
        if ($user->getKey() === $request->user()->getKey()) {
            if ($v['Rol_User'] !== 'Admin' || !(bool) $v['estado']) {
                return back()->withErrors(['Rol_User' => 'No puedes quitarte tus propios permisos de administrador.']);
            }
        }
        if (!empty($v['password'])) $v['Contrasena'] = Hash::make($v['password']);
        unset($v['password'], $v['password_confirmation']);
        $user->update($v);
        return redirect()->route('admin.dashboard', ['panel'=>'usuarios'])->with('success', 'Usuario actualizado.');
    }

    public function toggle(Request $request, User $user)
    {
        if ($request->user()->is($user)) return back()->withErrors(['estado'=>'No puedes desactivar tu propia cuenta.']);
        $next = !$user->estado;
        $this->ensureNotLastAdmin($user, ['estado' => $next]);
        $user->update(['estado'=>$next]);
        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->is($user)) return back()->withErrors(['usuario' => 'No puedes eliminar tu propia cuenta.']);
        $this->ensureNotLastAdmin($user, ['estado' => 0]);
        if ($user->compras()->exists() || \App\Models\AuditoriaCorreo::where('id_usuario', $user->ID_user)->exists()) {
            return back()->withErrors(['usuario' => 'Este usuario tiene compras o auditorías asociadas. Desactívalo para conservar el historial.']);
        }
        $user->delete();
        return redirect()->route('admin.dashboard', ['panel'=>'usuarios'])->with('success', 'Usuario eliminado.');
    }
}
