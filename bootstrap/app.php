<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'department' => \App\Http\Middleware\EnsureDepartmentAccess::class,
            'session.valid' => \App\Http\Middleware\EnsureValidSession::class,
        ]);

        // No session (never logged in, or it expired): the "auth" middleware sends the user here.
        $middleware->redirectGuestsTo(function (Request $request) {
            $request->session()->flash('error', 'Please log in to continue.');

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 419 = CSRF token mismatch, usually because the session expired while a form was open.
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419 && ! $request->expectsJson()) {
                return redirect()->route('login')->with('error', 'Your session has expired. Please log in again.');
            }
        });
    })->create();
