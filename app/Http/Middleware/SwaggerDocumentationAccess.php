<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SwaggerDocumentationAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment(['local', 'testing'])) {
            return $next($request);
        }

        if (app()->environment('production') && config('l5-swagger.defaults.access.production_enabled', false)) {
            return $next($request);
        }

        abort(404);
    }
}
