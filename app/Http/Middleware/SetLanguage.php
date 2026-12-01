<?php

namespace App\Http\Middleware;

use App\Support\Languages;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/** "?lang=el" chooses a language; it is remembered and the address is cleaned. */
class SetLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        $asked = $request->query('lang');

        if (is_string($asked) && isset(Languages::NAMES[$asked])) {
            app()->setLocale($asked);
            $this->remember($request, $asked);
            $cookie = Cookie::make(Languages::COOKIE, $asked, 60 * 24 * 365, '/', Languages::cookieDomain($request), $request->secure(), true, false, 'lax');

            if ($request->isMethod('GET')) {
                return redirect($request->fullUrlWithoutQuery('lang'))->withCookie($cookie)->header('Cache-Control', 'no-store, private');
            }
            Cookie::queue($cookie);
        } else {
            $language = Languages::preferred($request);
            app()->setLocale($language);
            $this->remember($request, $language);
        }

        $response = $next($request);
        $response->headers->set('Content-Language', app()->getLocale());
        $response->setVary('Accept-Language, Cookie', false);

        return $response;
    }

    /** So that emails come in the same language. */
    private function remember(Request $request, string $language): void
    {
        $user = $request->user();

        if ($user && $user->locale !== $language) {
            $user->forceFill(['locale' => $language])->saveQuietly();
        }
    }
}
