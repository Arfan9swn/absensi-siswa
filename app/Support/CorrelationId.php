<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

final class CorrelationId
{
    private static ?string $id = null;

    public static function set(?string $id = null): void
    {
        self::$id = $id ?? (string) Str::uuid();
    }

    public static function current(): string
    {
        return self::$id ?? (string) Str::uuid();
    }

    public static function reset(): void
    {
        self::$id = null;
    }
}
