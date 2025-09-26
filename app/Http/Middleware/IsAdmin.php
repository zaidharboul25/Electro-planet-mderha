<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Vérifier si l'utilisateur est admin (email admin@admin.com)
        if (Auth::user()->email !== 'admin@admin.com') {
            abort(403, 'Accès non autorisé. Cette zone est réservée aux administrateurs.');
        }

        return $next($request);
    }
}
