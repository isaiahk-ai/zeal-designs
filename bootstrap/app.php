<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust the live-preview proxy (and production load balancers) so the
        // request scheme/host come from X-Forwarded-* headers. Without this,
        // asset()/url()/route() emit http://localhost:8000 URLs that the
        // preview browser cannot reach, and the page renders unstyled.
        $middleware->trustProxies(at: '*');
        $middleware->trustHosts(at: fn () => ['*']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
