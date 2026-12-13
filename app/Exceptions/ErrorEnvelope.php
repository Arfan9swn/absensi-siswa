<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class ErrorEnvelope
{
    public static function make(
        string $code,
        string $message,
        int $status,
        string $source = 'backend',
        ?array $details = null,
        ?string $route = null,
        ?string $correlationId = null,
    ): array {
        $correlationId ??= \App\Support\CorrelationId::current();
        $route ??= request() ? request()->method().' '.request()->path() : null;

        return [
            'error' => [
                'code' => $code,
                'message' => $message,
                'status' => $status,
                'source' => $source,
                'correlation_id' => $correlationId,
                'details' => $details,
                'route' => $route,
                'timestamp' => Carbon::now()->toISOString(),
            ],
        ];
    }
}
