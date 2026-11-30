<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRol
{

    public function handle(Request $request, Closure $next, string $rol): Response
    {

        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        if ($user->rol !== $rol) {
            if ($user->rol === 'admin') {
                $redirectUrl = '/admin/dashboard';
            } elseif ($user->rol === 'profesor') {
                $redirectUrl = '/profesor/dashboard';
            } else {
                $redirectUrl = '/alumno/dashboard';
            }

            return redirect($redirectUrl)->with('error', 'Acceso no autorizado.');
        }

        return $next($request);
    }
}
