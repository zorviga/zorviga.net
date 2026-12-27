<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UseFileSessionForCpanel
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('cpanel/migrations*')) {
            config(['session.driver' => 'file']);
        }

        return $next($request);
    }
}
