<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Configuration CORS
        $middleware->append(\App\Http\Middleware\Cors::class);
        
        // Middleware d'authentification
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'client' => \App\Http\Middleware\ClientMiddleware::class,
        ]);
        
        // Désactiver la vérification CSRF pour l'API du chatbot
        $middleware->validateCsrfTokens(except: [
            'chatbot/reply',
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
