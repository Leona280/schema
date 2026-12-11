<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PastikanAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->peran !== 'admin') {
            abort(403, 'Halaman ini hanya untuk admin.');
        }

        return $next($request);
    }
}
