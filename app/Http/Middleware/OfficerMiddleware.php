<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OfficerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->isOfficer()) {
            return $next($request);
        }

        return abort(403, 'Unauthorized - Officer access only');
    }
}