<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireToken
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->cookie('access_token')) {
            return redirect()->route('login.form')->withErrors([
                'auth' => 'Silakan login dulu.',
            ]);
        }
        return $next($request);
    }
}
