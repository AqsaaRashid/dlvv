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
   
    ->withMiddleware(function (Middleware $middleware) {

    // ⬇ Aliases (Already correct)
    $middleware->alias([
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        '2fa'  => \PragmaRX\Google2FALaravel\Middleware::class,
        'ip.restrict' => \App\Http\Middleware\IpRestriction::class,
    ]);

    // ⬇ ADD THIS FOR VAULT AUTO-LOCK TO WORK ON EVERY REQUEST
    $middleware->append(\App\Http\Middleware\VaultLockMiddleware::class);
})

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
