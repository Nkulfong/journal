<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie si un utilisateur est connecté ET si son champ is_admin est à 1
        if (Auth::check() && Auth::user()->is_admin) {
            return $next($request);
        }

        // Si l'utilisateur n'est pas un administrateur, on le redirige.
        return redirect('/')->with('error', 'Accès non autorisé.');
    }
}
