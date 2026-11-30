<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireConsentStaff
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless((bool) $request->user()?->is_consent_staff, 403);

        return $next($request);
    }
}
