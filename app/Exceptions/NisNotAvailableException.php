<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;

class NisNotAvailableException extends ValidationException
{
    public function __construct(string $message = 'NIS tidak tersedia atau sudah digunakan.')
    {
        parent::__construct(['nis' => [$message]], $message, 422);
    }
}
