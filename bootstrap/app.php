<?php

use App\Http\Middleware\SetApiLanguage;
use App\Http\Middleware\SetLanguage;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\StrictTransportSecurity::class); // HTTPS only, for browsers
        $middleware->encryptCookies(except: ['parla_language']); // shared by the Parla sites
        $middleware->web(append: [SetLanguage::class]);
        $middleware->api(append: [SetApiLanguage::class]);
        $middleware->throttleApi(); // the "api" limit in AppServiceProvider
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo('/membership');
        $middleware->preventRequestForgery(except: ['webhooks/payments/membership', 'webhooks/donations']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
