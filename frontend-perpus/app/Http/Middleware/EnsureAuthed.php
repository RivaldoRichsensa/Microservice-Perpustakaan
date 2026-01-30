<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAuthed
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->cookie('access_token')) {
            return redirect('/login')->withErrors('Silakan login dulu.');
        }
        return $next($request);
    }
}
