<?php

use App\Http\Middleware\PreventBackHistory;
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
        // for forword porting
        // $middleware->trustProxies(at: '*');
        // end
    $middleware->alias([
                'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,

                'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,

                'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
                'prevent-back-history' => PreventBackHistory::class,
            ]);

            // customer login page
            $middleware->redirectGuestsTo(fn ($request) =>
                $request->is('admin/*') ? route('admin.login') : route('login')
            );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
