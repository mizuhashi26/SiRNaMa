<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Redam peringatan deprecated PDO::MYSQL_ATTR_SSL_CA dari config bawaan Laravel 11 saat dijalankan di PHP 8.5+
if (PHP_VERSION_ID >= 80500) {
    $previousErrorHandler = set_error_handler(static function (int $severity, string $message, string $file = '', int $line = 0) use (&$previousErrorHandler): bool {
        if (
            ($severity === E_DEPRECATED || $severity === E_USER_DEPRECATED)
            && str_contains($message, 'MYSQL_ATTR_SSL_CA')
            && str_ends_with(str_replace('\\', '/', $file), 'vendor/laravel/framework/config/database.php')
        ) {
            return true;
        }

        return $previousErrorHandler ? (bool) $previousErrorHandler($severity, $message, $file, $line) : false;
    });
}

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'api/webhook/fonnte',
            'api/webhook/fonnte/*',
        ]);

        $middleware->alias([
            'superadmin' => \App\Http\Middleware\EnsureSuperAdmin::class,
            'contentadmin' => \App\Http\Middleware\EnsureContentAdmin::class,
            'nocache' => \App\Http\Middleware\PreventBackHistory::class,
            'admin.idle' => \App\Http\Middleware\EnforceAdminIdleTimeout::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (\Throwable $e) {
            error_log(sprintf(
                'LARAVEL_ERR: [%s] %s in %s:%d (db_host=%s db_port=%s)',
                get_class($e),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
                (string) config('database.connections.mysql.host'),
                (string) config('database.connections.mysql.port')
            ));
        });
    })->create();
