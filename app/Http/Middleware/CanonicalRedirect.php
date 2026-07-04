<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalRedirect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->header('host');
        $uri = $request->getRequestUri();
        $path = $request->getPathInfo();
        
        $shouldRedirect = false;
        $targetHost = $host;
        $targetUri = $uri;

        // 1. Redirect www to non-www
        if (is_string($host) && str_starts_with(strtolower($host), 'www.')) {
            $targetHost = substr($host, 4);
            $shouldRedirect = true;
        }

        // 2. Redirect /public/ or /public to clean URL (without redirect chains)
        if (preg_match('#^/public(?:/|$)#i', $path)) {
            $targetUri = preg_replace('#^/public(?:/|$)#i', '/', $uri);
            if (str_starts_with($targetUri, '//')) {
                $targetUri = '/' . ltrim($targetUri, '/');
            }
            $shouldRedirect = true;
        }

        if ($shouldRedirect) {
            $scheme = $request->secure() ? 'https' : 'http';
            
            // Enforce HTTPS on production zensoltech.com
            if (str_contains(strtolower($targetHost), 'zensoltech.com')) {
                $scheme = 'https';
            }
            
            $destination = $scheme . '://' . $targetHost . $targetUri;
            
            return redirect()->away($destination, 301);
        }

        return $next($request);
    }
}
