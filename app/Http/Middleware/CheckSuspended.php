<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Vérifie, à chaque requête d'un utilisateur connecté, que son compte
 * n'a pas été suspendu par un administrateur depuis sa dernière connexion.
 * Si c'est le cas, il est immédiatement déconnecté.
 */
class CheckSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->isSuspended()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/connexion')->with('error', 'Votre compte a été suspendu par un administrateur.');
        }

        return $next($request);
    }
}
