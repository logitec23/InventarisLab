<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\CanCancelPeminjaman;
use App\Http\Middleware\CanRequestPeminjaman;
use App\Http\Middleware\CanViewPeminjaman;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Middleware\UserActive;
use App\Http\Middleware\UserAuth;
use App\Http\Middleware\UserMiddleware;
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
        $middleware->alias([
            'auth.admin' => AdminMiddleware::class,
            'auth.user' => UserMiddleware::class,
            'user.active' => UserActive::class,
            'prevent.back.history' => PreventBackHistory::class,
            'can.request.peminjaman' => CanRequestPeminjaman::class,
            'can.view.peminjaman' => CanViewPeminjaman::class,
            'can.cancel.peminjaman' => CanCancelPeminjaman::class,
        ]);
        
        $middleware->group('web', [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            // Tambahkan middleware global web di sini
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();