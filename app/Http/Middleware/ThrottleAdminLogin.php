<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/** Limite les tentatives de connexion à l'administration : 5 par minute et par couple adresse IP / identifiant. */
class ThrottleAdminLogin
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->isMethod('POST') || substr($request->path(), -10) !== 'auth/login') {
            return $next($request);
        }

        $cle = 'admin-login|' . $request->ip() . '|' . strtolower((string) $request->input('username'));
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            $secondes = RateLimiter::availableIn($cle);
            return back()->withInput($request->except('password'))
                ->withErrors(['username' => "Trop de tentatives. Réessayez dans {$secondes} secondes."]);
        }

        RateLimiter::hit($cle, 60);
        $response = $next($request);

        // connexion réussie (redirection hors page de connexion) : on remet le compteur à zéro
        if ($response->isRedirection() && substr((string) $response->headers->get('Location'), -10) !== 'auth/login') {
            RateLimiter::clear($cle);
        }

        return $response;
    }
}
