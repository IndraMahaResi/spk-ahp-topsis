<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserData
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $route = $request->route();
        
        // Periksa apakah user memiliki akses ke data yang diminta
        if ($route->hasParameter('kriteria')) {
            $kriteria = $route->parameter('kriteria');
            if ($kriteria->user_id !== $user->id) {
                abort(403);
            }
        }
        
        if ($route->hasParameter('alternatif')) {
            $alternatif = $route->parameter('alternatif');
            if ($alternatif->user_id !== $user->id) {
                abort(403);
            }
        }
        
        return $next($request);
    }
}