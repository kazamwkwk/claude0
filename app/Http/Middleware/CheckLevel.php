<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatas akses berdasarkan user_level. Contoh pemakaian: ->middleware('level:Admin')
 */
class CheckLevel
{
    public function handle(Request $request, Closure $next, string $level): Response
    {
        if (! Auth::check() || Auth::user()->user_level !== $level) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
