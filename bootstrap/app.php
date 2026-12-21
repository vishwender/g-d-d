<?php

use App\Http\Middleware\SetRobotsHeader;
use App\Website\Http\Middleware\ResolveWebsite;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SetRobotsHeader::class);
        $middleware->prependToGroup('web', ResolveWebsite::class);
        $middleware->trimStrings(except: ['new_password', 'new_password_confirmation']);
        $middleware->redirectGuestsTo(fn (Request $request) => route('login-form'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
