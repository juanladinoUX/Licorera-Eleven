<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireAgeDeclaration
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('acceso-mayores') || $request->is('acceso-mayores/confirmar') || $request->is('up')) {
            return $next($request);
        }
        if ($request->session()->get('eleven_mayor_edad') === true) {
            return $next($request);
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Es necesario confirmar la mayoría de edad.'], 403);
        }
        return redirect()->route('age.notice');
    }
}
