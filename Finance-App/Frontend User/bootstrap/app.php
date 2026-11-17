<?php

use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\TrustProxies;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Header keamanan global
        $middleware->append(SecurityHeaders::class);

        // Alias middleware
        $middleware->alias([
            'check.role' => CheckRole::class,
        ]);

        app()->booted(static function (): void {
            $raw = trim((string) config('app.trusted_proxies', ''));

            if ($raw === '') {
                return;
            }

            TrustProxies::at(
                in_array($raw, ['*', '**'], true)
                    ? $raw
                    : array_values(array_filter(array_map('trim', explode(',', $raw))))
            );
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
