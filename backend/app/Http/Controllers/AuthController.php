<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ElevenUserValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin() { return view('login'); }
    public function showRegister() { return view('registro'); }
    public function showPasswordHelp() { return view('recuperar'); }
    public function showResetForm(string $token) { return view('restablecer', ['token' => $token]); }

    public function register(Request $request)
    {
        // Mensajes en español aunque una instalación antigua conserve APP_LOCALE=en.
        app()->setLocale('es');
        $v = $request->validate([
            'Nombre' => ElevenUserValidation::nombre(),
            'Apellido' => ElevenUserValidation::nombre(),
            'N_Documento' => array_merge(ElevenUserValidation::documento(), [Rule::unique('usuario', 'N_Documento')]),
            'Tipo_Documento' => ['required', Rule::in(['CC', 'CE'])],
            'Fecha_Nacimiento' => ElevenUserValidation::fechaNacimiento(),
            'Telefono' => ElevenUserValidation::telefono(),
            'Ciudad' => ElevenUserValidation::ciudadPais(),
            'Pais_Residencia' => ElevenUserValidation::ciudadPais(),
            'Correo' => ['required', 'email', 'max:50', Rule::unique('usuario', 'Correo')],
            'Direccion' => ElevenUserValidation::direccion(),
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        User::create([
            'Nombre' => $v['Nombre'],
            'Apellido' => $v['Apellido'],
            'N_Documento' => $v['N_Documento'],
            'Tipo_Documento' => $v['Tipo_Documento'],
            'Fecha_Nacimiento' => $v['Fecha_Nacimiento'],
            'Telefono' => $v['Telefono'],
            'Ciudad' => $v['Ciudad'],
            'Pais_Residencia' => $v['Pais_Residencia'],
            'Correo' => $v['Correo'],
            'Direccion' => $v['Direccion'],
            'Rol_User' => 'Cliente',
            'Contrasena' => Hash::make($v['password']),
            'estado' => 1,
        ]);

        // No iniciar sesión automáticamente: el usuario debe introducir sus credenciales.
        return redirect()->route('login')
            ->with('register_success', true)
            ->with('registered_email', $v['Correo']);
    }

    public function login(Request $request)
    {
        $v = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where('Correo', $v['email'])
            ->where('estado', 1)
            ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Correo o contraseña incorrectos o cuenta inactiva.'])->onlyInput('email');
        }

        $stored = (string) $user->Contrasena;
        $plain = (string) $v['password'];
        $valid = false;

        if ($stored !== '') {
            $hashInfo = password_get_info($stored);
            if ($hashInfo['algo'] !== null) {
                $valid = Hash::check($plain, $stored);
            } else {
                $valid = hash_equals($stored, $plain);
                if ($valid) {
                    $user->Contrasena = Hash::make($plain);
                    $user->save();
                }
            }
        }

        if (!$valid) {
            return back()->withErrors(['email' => 'Correo o contraseña incorrectos o cuenta inactiva.'])->onlyInput('email');
        }

        if ($user->Fecha_Nacimiento && $user->Fecha_Nacimiento->gt(\Carbon\Carbon::today('America/Bogota')->subYears(18))) {
            return back()->withErrors(['email' => 'El acceso a esta plataforma está reservado para mayores de 18 años.'])->onlyInput('email');
        }

        Auth::login($user, false);
        $request->session()->regenerate();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('show_admin_transition', true);
        }
        return redirect()->route('home');
    }

    public function requestPasswordReset(Request $request)
    {
        $v = $request->validate(['Correo' => ['required', 'email', 'max:50']]);
        // La respuesta es genérica para no confirmar si una dirección está registrada.
        PasswordBroker::broker()->sendResetLink(['Correo' => $v['Correo']]);
        return back()->with('success', 'Si esa dirección está registrada, recibirás instrucciones de recuperación.');
    }

    public function resetPassword(Request $request)
    {
        $v = $request->validate([
            'token' => ['required', 'string'],
            'Correo' => ['required', 'email', 'max:50'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);
        $result = PasswordBroker::broker()->reset($v, function (User $user, string $password) {
            $user->Contrasena = Hash::make($password);
            $user->save();
        });
        if ($result === PasswordBroker::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Tu contraseña se restableció. Ya puedes iniciar sesión.');
        }
        return back()->withErrors(['Correo' => 'El enlace no es válido o expiró. Solicita otro.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function profile() { return view('perfil'); }

    public function updateProfile(Request $request)
    {
        app()->setLocale('es');
        $user = $request->user();
        $v = $request->validate([
            'Nombre' => ElevenUserValidation::nombre(),
            'Apellido' => ElevenUserValidation::nombre(),
            'Direccion' => ElevenUserValidation::direccion(),
            'Telefono' => ElevenUserValidation::telefono(false),
            'Ciudad' => ElevenUserValidation::ciudadPais(false),
            'Pais_Residencia' => ElevenUserValidation::ciudadPais(false),
            'current_password' => ['required_with:password'],
            'password' => ['nullable','confirmed',Password::min(8)->mixedCase()->numbers()],
        ]);
        $user->Nombre = $v['Nombre'];
        $user->Apellido = $v['Apellido'];
        $user->Direccion = $v['Direccion'];
        $user->Telefono = $v['Telefono'] ?? null;
        $user->Ciudad = $v['Ciudad'] ?? null;
        $user->Pais_Residencia = $v['Pais_Residencia'] ?? null;
        if (!empty($v['password'])) {
            $current = (string) ($v['current_password'] ?? '');
            $stored = (string) $user->Contrasena;
            $hashInfo = password_get_info($stored);
            $matchesCurrent = $hashInfo['algo'] !== null
                ? Hash::check($current, $stored)
                : hash_equals($stored, $current);

            if (!$matchesCurrent) {
                return back()->withErrors(['current_password' => 'La contraseña actual no coincide.'])->withInput();
            }
            $user->Contrasena = Hash::make($v['password']);
        }
        $user->save();
        return redirect()->route('home')->with('profile_updated', 'Datos actualizados correctamente');
    }
}
