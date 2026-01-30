<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('access_token')) {
            return redirect('/login')->withErrors(['api' => 'Silakan login dulu.']);
        }
        return $next($request);
    }
}
