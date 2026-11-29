<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/** API privada: token aleatorio de 256 bits, almacenado únicamente como SHA-256. */
class AuthenticateMobileApi
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        if (!is_string($token) || !preg_match('/^elv1_[a-f0-9]{64}$/D', $token)) {
            return response()->json(['message' => 'Inicia sesión en Eleven Móvil.'], 401);
        }

        $record = DB::table('eleven_api_tokens')
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->first();
        if (!$record) {
            return response()->json(['message' => 'La sesión expiró o fue cerrada.'], 401);
        }

        $user = User::query()->find($record->user_id);
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message' => 'Acceso reservado a administradores activos.'], 403);
        }
        if ($user->Fecha_Nacimiento && $user->Fecha_Nacimiento->gt(\Carbon\Carbon::today('America/Bogota')->subYears(18))) {
            return response()->json(['message' => 'Acceso no autorizado.'], 403);
        }

        // Aislar la identidad móvil: la sesión web del navegador no autentica esta API.
        $request->setUserResolver(static fn () => $user);
        $request->attributes->set('eleven_mobile_token_id', $record->id);
        Auth::guard('web')->setUser($user);
        DB::table('eleven_api_tokens')->where('id', $record->id)->update(['last_used_at' => now()]);
        return $next($request);
    }
}
