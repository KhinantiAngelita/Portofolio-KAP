<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EdgeCachePublic
{
    /**
     * Global outermost middleware: strips Set-Cookie on public read-only responses
     * explicitly marked with Vercel-CDN-Cache-Control so Vercel Edge CDN can cache them.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET') &&
            $response->getStatusCode() === 200 &&
            $response->headers->has('Vercel-CDN-Cache-Control') &&
            !$request->user()
        ) {
            $response->headers->remove('Set-Cookie');
        }

        return $response;
    }
}
