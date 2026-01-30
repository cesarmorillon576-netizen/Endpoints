<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IpFilterMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /*$admitedIps = '127.0.0.1';
        if (!in_array($request->ip(), $admitedIps)) {
            return response()->json(['error' => 'Acceso denegado. Ip no admitida'], 403);
        }
        return $next($request);
        */
        return $next($request);
    }
}
