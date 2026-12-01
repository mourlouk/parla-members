<?php

namespace App\Http\Middleware;

use App\Support\Languages;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** The app says its language in Accept-Language. */
class SetApiLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale(Languages::ofBrowser($request));

        return $next($request);
    }
}
