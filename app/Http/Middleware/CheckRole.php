<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Verificar si el usuario está autenticado
        if (!auth()->check()) {
            return redirect()->route('Inicio-Sesion')->with('error', 'Debes iniciar sesión');
        }

        $user = auth()->user();

        // Verificar si el usuario está activo
        if (!$user->isActivo()) {
            auth()->logout(); // cerrar sesión automáticamente
            return redirect()->route('Inicio-Sesion')->with('error', 'Tu cuenta ha sido desactivada. Consulta con el administrador del sistema.');
        }

        // Verificar si el usuario tiene alguno de los roles permitidos
        if (!$user->hasAnyRole($roles)) {
            abort(403, 'No tienes permisos para acceder a esta página');
        }

        return $next($request);
    }
}