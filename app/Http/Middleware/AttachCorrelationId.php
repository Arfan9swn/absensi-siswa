<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\CorrelationId;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AttachCorrelationId
{
    public function handle(Request $request, Closure $next): Response
    {
        CorrelationId::set($request->header('X-Correlation-ID'));

        $response = $next($request);

        $response->headers->set('X-Correlation-ID', CorrelationId::current());

        return $response;
    }
}
