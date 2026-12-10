<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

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
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

// Redirect storage to /tmp/storage on Vercel or any read-only serverless filesystem
$isReadOnlyServerless = getenv('VERCEL')
    || isset($_ENV['VERCEL'])
    || isset($_SERVER['VERCEL'])
    || !is_writable(dirname(__DIR__).'/storage');

if ($isReadOnlyServerless) {
    $tmpStorage = '/tmp/storage';
    foreach ([
        $tmpStorage.'/app/public',
        $tmpStorage.'/framework/cache/data',
        $tmpStorage.'/framework/sessions',
        $tmpStorage.'/framework/testing',
        $tmpStorage.'/framework/views',
        $tmpStorage.'/logs',
    ] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }
    $app->useStoragePath($tmpStorage);
}

return $app;
