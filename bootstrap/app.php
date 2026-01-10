<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        App\Providers\FortifyServiceProvider::class,
    ])
    ->withRouting(

        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([

            // APPUNTI PUNTO 10 INIZIO ///////////////////////////////////////////////////////////////////////////////////
                 'admin' => \App\Http\Middleware\AdminMiddleware::class, // Dopo vedi web.php PUNTO 11 APPUNTI
            // FINE APPUNTI PUNTO 10////////////////////////////////////////////////////////////////////////////////////

            'auth' => \App\Http\Middleware\Authenticate::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,

             // APPUNTI PUNTO 25 INIZIO //////////////////////////////////////////////////////////////////////////////////////////////////////////
                 'block_suspicious_ips' => \App\Http\Middleware\BlockSuspiciousIPs::class, // ANDIAMO IN WEB.PHP VEDI APPUNTI PUNTO 26
            // FINE APPUNTI PUNTO 25///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
