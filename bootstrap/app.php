<?php

use App\Http\Middleware\SetRobotsHeader;
use App\Website\Http\Middleware\BlockBannedMembers;
use App\Website\Http\Middleware\ResolveWebsite;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SetRobotsHeader::class);
        $middleware->prependToGroup('web', ResolveWebsite::class);
        $middleware->appendToGroup('web', BlockBannedMembers::class);
        $middleware->trimStrings(except: ['new_password', 'new_password_confirmation']);
        // Homepage searches by guests go to register; see App\Website\Support\PendingSearch.
        $middleware->redirectGuestsTo(fn (Request $request) => route(
            $request->routeIs('search-results') ? 'register-form' : 'login-form'
        ));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        // A missing image or script needs no full page.
        $exceptions->render(fn (NotFoundHttpException $e, Request $request) => preg_match(
            '/\.(?:png|jpe?g|webp|gif|svg|ico|css|js|map|woff2?)$/i', $request->path()
        ) ? response('Not found', 404, ['Content-Type' => 'text/plain']) : null);
    })->create();
