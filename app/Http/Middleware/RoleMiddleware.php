<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Jika user tidak memiliki role yang sesuai, redirect ke dashboard dengan pesan
        if (session('user.role') != $role) {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
        return $next($request);
    }
}
