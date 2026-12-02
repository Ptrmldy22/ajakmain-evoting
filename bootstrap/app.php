<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (\Throwable $e) {
            if (str_starts_with(__DIR__, '/var/task') || getenv('VERCEL') || getenv('VERCEL_ENV')) {
                error_log('VERCEL_EXC: ' . get_class($e) . ' - ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
            }
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($e->getStatusCode() === 419 && ! $request->expectsJson()) {
                return redirect()
                    ->route('home')
                    ->with('error', 'Sesi halaman telah kedaluwarsa dan baru saja diperbarui. Silakan ulangi aksi Anda.');
            }
        });
    })->create();

if (str_starts_with(__DIR__, '/var/task') || getenv('VERCEL') || getenv('VERCEL_ENV') || ! is_writable(dirname(__DIR__).'/storage')) {
    $app->useStoragePath('/tmp/storage');
}

return $app;
