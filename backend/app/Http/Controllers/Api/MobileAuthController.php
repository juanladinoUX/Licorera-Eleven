<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MobileAuthController extends Controller
{
    public function login(Request $request)
    {
        $v = $request->validate([
            'email' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string', 'max:256'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);
        $user = User::where('Correo', $v['email'])->first();
        $stored = (string) ($user?->Contrasena ?? '');
        // Respuesta uniforme: no revela la existencia de usuarios o roles.
        $valid = $stored !== '' && $user !== null && (
            password_get_info($stored)['algo'] !== null
                ? Hash::check($v['password'], $stored)
                : hash_equals($stored, $v['password'])
        );
        if (!$valid || !$user->isAdmin() || ($user->Fecha_Nacimiento && $user->Fecha_Nacimiento->gt(Carbon::today('America/Bogota')->subYears(18)))) {
            return response()->json(['message' => 'Credenciales incorrectas o sin permiso de administrador.'], 401);
        }
        if (password_get_info($stored)['algo'] === null) {
            $user->Contrasena = Hash::make($v['password']);
            $user->save();
        }

        $raw = 'elv1_'.bin2hex(random_bytes(32));
        $expires = now()->addHours(12);
        DB::transaction(function () use ($user, $raw, $expires, $v) {
            DB::table('eleven_api_tokens')->where('user_id', $user->ID_user)->where('expires_at', '<=', now())->delete();
            // Máximo cinco sesiones simultáneas por administrador.
            $old = DB::table('eleven_api_tokens')->where('user_id', $user->ID_user)
               ->orderByDesc('id')->pluck('id')->slice(4);
            if ($old->isNotEmpty()) DB::table('eleven_api_tokens')->whereIn('id', $old)->delete();
            DB::table('eleven_api_tokens')->insert([
                'user_id' => $user->ID_user,
                'token_hash' => hash('sha256', $raw),
                'device_name' => $v['device_name'] ?? 'Eleven Móvil',
                'expires_at' => $expires,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        });
        return response()->json([
            'token_type' => 'Bearer', 'access_token' => $raw,
            'expires_at' => $expires->toIso8601String(),
            'user' => ['id' => $user->ID_user, 'nombre' => trim($user->Nombre.' '.$user->Apellido), 'rol' => 'Admin'],
        ], 200, ['Cache-Control' => 'no-store']);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        return response()->json(['data' => [
            'id' => $user->ID_user, 'nombre' => trim($user->Nombre.' '.$user->Apellido),
            'correo' => $user->Correo, 'rol' => 'Admin',
        ]], 200, ['Cache-Control' => 'no-store']);
    }

    public function logout(Request $request)
    {
        DB::table('eleven_api_tokens')->where('id', $request->attributes->get('eleven_mobile_token_id'))->delete();
        return response()->noContent();
    }
}
