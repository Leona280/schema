<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PastikanStaf
{
    public function handle(Request $request, Closure $next)
    {
        if (!in_array($request->user()?->peran, ['guru', 'admin'], true)) {
            abort(403, 'Halaman ini hanya untuk guru dan admin.');
        }

        return $next($request);
    }
}
