<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureUserNotSuspended;
use App\Http\Middleware\TrackWebActivity;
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
        $middleware->appendToGroup('web', [
            EnsureUserNotSuspended::class,
            TrackWebActivity::class,
        ]);

        $middleware->alias([
            'role' => EnsureRole::class,
            'not_suspended' => EnsureUserNotSuspended::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            return redirect()->back()
                ->withInput($request->except('password', 'password_confirmation', '_token'))
                ->with('warning', 'Sesi formulir Anda telah disegarkan otomatis (Page Expired diperbarui). Silakan klik tombol simpan/masuk kembali.');
        });
    })->create();
