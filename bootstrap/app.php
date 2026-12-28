<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Alamat yang hanya punya aksi simpan/hapus (misalnya /alat/8) dibuka lewat browser: tampilkan 404 biasa
        $exceptions->map(
            MethodNotAllowedHttpException::class,
            fn(MethodNotAllowedHttpException $e) => request()->isMethod('GET') ? new NotFoundHttpException(previous: $e) : $e
        );
    })->create();
