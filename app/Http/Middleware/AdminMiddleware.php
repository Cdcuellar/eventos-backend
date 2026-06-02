<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de verificación de administrador.
 *
 * Restringe el acceso a rutas exclusivas para usuarios
 * con el rol admin y responde con 403 cuando no se cumple.
 */
class AdminMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        if (
            !$request->user() ||
            $request->user()->role !== 'admin'
        ) {
            return response()->json([
                'message' => 'Acceso denegado'
            ], 403);
        }

        return $next($request);
    }
}