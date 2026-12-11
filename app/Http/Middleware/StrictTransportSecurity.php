<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * HSTS: tells browsers to reach the Parla sites only over HTTPS for a year,
 * subdomains included. Sent only over HTTPS in production. Browsers keep it
 * until it runs out, so lower MAX_AGE well before ever serving a site without HTTPS.
 */
class StrictTransportSecurity
{
    /** One year, in seconds */
    private const MAX_AGE = 31536000;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->secure() && app()->environment('production') && ! $response->headers->has('Strict-Transport-Security')) {
            $response->headers->set('Strict-Transport-Security', 'max-age='.self::MAX_AGE.'; includeSubDomains');
        }

        return $response;
    }
}
