<?php

namespace App\Http\Middleware;

use App\Enums\RoleEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        // Usuario no autenticado
        if (!$user) {
            return redirect()->route('login');
        }

        // Verificar rol ADMIN
        if ($user->role->name !== RoleEnum::ADMIN->value) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
