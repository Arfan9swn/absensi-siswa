<?php

use App\Http\Middleware\AttachCorrelationId;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\RoleMiddleware;
use App\Support\CorrelationId;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            AttachCorrelationId::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (\Throwable $e) {
            $request = request();
            $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
            $correlationId = CorrelationId::current();

            // Always log with correlation context.
            Log::error('request.error', [
                'correlation_id' => $correlationId,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'status' => $status,
                'route' => $request->fullUrl(),
                'trace' => app()->environment('production') ? null : $e->getTraceAsString(),
            ]);

            // Invalid credentials → 401 (never redirect to login).
            if ($e instanceof \App\Exceptions\Authentication\InvalidCredentialsException) {
                $envelope = \App\Exceptions\ErrorEnvelope::make(
                    'INVALID_CREDENTIALS',
                    $e->getMessage() ?? 'NIS/NIP atau password salah.',
                    401,
                    'backend',
                    null,
                    $request->method().' '.$request->path(),
                    $correlationId,
                );
                if ($request->expectsJson() || $request->is('api/*') || $request->header('X-Inertia')) {
                    return response()->json($envelope, 401);
                }
                return response($envelope['error']['message'], 401, [
                    'Content-Type' => 'text/html; charset=utf-8',
                    'X-Correlation-ID' => $correlationId,
                ]);
            }

            // Inactive account → 403.
            if ($e instanceof \App\Exceptions\AccountInactiveException) {
                $envelope = \App\Exceptions\ErrorEnvelope::make(
                    'ACCOUNT_INACTIVE',
                    $e->getMessage() ?? 'Akun Anda tidak aktif. Hubungi administrator.',
                    403,
                    'backend',
                    null,
                    $request->method().' '.$request->path(),
                    $correlationId,
                );
                if ($request->expectsJson() || $request->is('api/*') || $request->header('X-Inertia')) {
                    return response()->json($envelope, 403);
                }
                return response($envelope['error']['message'], 403, [
                    'Content-Type' => 'text/html; charset=utf-8',
                    'X-Correlation-ID' => $correlationId,
                ]);
            }

            // Rate limit → JSON envelope for Inertia/JSON, default page otherwise.
            if ($e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException) {
                if ($request->expectsJson() || $request->is('api/*') || $request->header('X-Inertia')) {
                    $envelope = \App\Exceptions\ErrorEnvelope::make(
                        'RATE_LIMITED',
                        'Terlalu banyak percobaan masuk. Coba lagi dalam '.($e->getRetryAfter() ?? 60).' detik.',
                        429,
                        'backend',
                        ['retry_after' => $e->getRetryAfter() ?? null],
                        $request->method().' '.$request->path(),
                        $correlationId,
                    );
                    return response()->json($envelope, 429);
                }
                return null;
            }

            // Everything else: let Laravel handle it normally
            // (validation redirect-back, default 403/404/500 pages, etc.).
            return null;
        });
    })->create();
