<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;

class AccountInactiveException extends AuthorizationException
{
    public function __construct(string $message = 'Akun Anda tidak aktif. Hubungi administrator.')
    {
        parent::__construct($message);
    }
}
