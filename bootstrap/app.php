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
            $status = $e->getStatusCode() ?? 500;
            $correlationId = CorrelationId::current();

            [$code, $source, $message, $details] = match (true) {
                $e instanceof \App\Exceptions\InvalidCredentialsException => [
                    'INVALID_CREDENTIALS',
                    'backend',
                    $e->getMessage() ?? 'NIS/NIP atau password salah.',
                    null,
                ],
                $e instanceof \App\Exceptions\AccountInactiveException => [
                    'ACCOUNT_INACTIVE',
                    'backend',
                    $e->getMessage() ?? 'Akun Anda tidak aktif. Hubungi administrator.',
                    null,
                ],
                $e instanceof \App\Exceptions\NisNotAvailableException => [
                    'NIS_NOT_AVAILABLE',
                    'backend',
                    $e->getMessage() ?? 'NIS tidak tersedia atau sudah digunakan.',
                    $e->errors(),
                ],
                $e instanceof \Illuminate\Validation\ValidationException => [
                    'VALIDATION_ERROR',
                    'backend',
                    $e->getMessage() ?? 'Data yang dikirim tidak valid.',
                    $e->errors(),
                ],
                $e instanceof \Illuminate\Auth\AuthenticationException => [
                    'UNAUTHENTICATED',
                    'backend',
                    $e->getMessage() ?? 'Autentikasi gagal.',
                    null,
                ],
                $e instanceof \Illuminate\Auth\Access\AuthorizationException => [
                    'FORBIDDEN',
                    'backend',
                    $e->getMessage() ?? 'Akses ditolak.',
                    null,
                ],
                $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException => [
                    'NOT_FOUND',
                    'backend',
                    'Data tidak ditemukan.',
                    null,
                ],
                $e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException => [
                    'RATE_LIMITED',
                    'backend',
                    'Terlalu banyak percobaan masuk. Coba lagi dalam '.($e->getRetryAfter() ?? 60).' detik.',
                    ['retry_after' => $e->getRetryAfter() ?? null],
                ],
                default => [
                    'INTERNAL_ERROR',
                    'backend',
                    'Terjadi kesalahan pada server. Hubungi administrator dengan kode korelasi.',
                    null,
                ],
            };

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                $code = 'NOT_FOUND';
                $status = 404;
                $source = 'backend';
            }

            Log::error('request.error', [
                'correlation_id' => $correlationId,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'status' => $status,
                'route' => $request->fullUrl(),
                'trace' => app()->environment('production') ? null : $e->getTraceAsString(),
            ]);

            $envelope = \App\Exceptions\ErrorEnvelope::make(
                $code,
                $message,
                $status,
                $source,
                $details,
                $request->method().' '.$request->path(),
                $correlationId,
            );

            // Unauthenticated (no identity) HTML requests still redirect to login.
            if ($e instanceof \Illuminate\Auth\AuthenticationException
                && ! $request->expectsJson()
                && ! $request->header('X-Inertia')
                && ! $request->is('api/*')) {
                return redirect()->guest('login');
            }

            // JSON / API / Inertia requests receive the standardized envelope.
            if ($request->expectsJson() || $request->is('api/*') || $request->header('X-Inertia')) {
                return response()->json($envelope, $status);
            }

            // HTML page requests render the Inertia error page with the same fields.
            return Inertia::render('Errors/Error', [
                'status' => $status,
                'code' => $code,
                'message' => $message,
                'source' => $source,
                'correlationId' => $correlationId,
                'details' => $details,
                'route' => $request->method().' '.$request->path(),
            ])->status($status);
        });
    })->create();
