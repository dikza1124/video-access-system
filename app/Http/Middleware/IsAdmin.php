<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle($request, Closure $next)
    {
        // Jika sudah login dan role = admin → izinkan
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Jika user biasa → lempar ke dashboard user
        return redirect('/dashboard');
    }
}
