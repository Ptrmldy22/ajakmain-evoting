<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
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

        $exceptions->respond(function (Response $response, \Throwable $e, Request $request) {
            if ($response->getStatusCode() >= 500 && (str_starts_with(__DIR__, '/var/task') || getenv('VERCEL') || getenv('VERCEL_ENV'))) {
                $safeMsg = preg_replace('/[^\x20-\x7E]/', '', substr($e->getMessage(), 0, 200));
                $rawPw = (string) env('DB_PASSWORD', '');
                $cleanPw = (string) config('database.connections.pgsql.password', '');
                $meta = ' [len=' . strlen($cleanPw) . ',q=' . (str_contains($rawPw, '"') ? '1' : '0') . ']';
                $response->headers->set('X-App-Error', get_class($e) . ': ' . $safeMsg . $meta . ' @ ' . basename($e->getFile()) . ':' . $e->getLine());
            }

            return $response;
        });
    })->create();

if (str_starts_with(__DIR__, '/var/task') || getenv('VERCEL') || getenv('VERCEL_ENV') || ! is_writable(dirname(__DIR__).'/storage')) {
    $app->useStoragePath('/tmp/storage');
}

return $app;
