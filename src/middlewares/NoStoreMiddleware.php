<?php

declare(strict_types=1);

namespace App\Middlewares;

use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Router\HttpMiddleware;
use Tempest\Router\HttpMiddlewareCallable;
use Tempest\Support\Priority;

#[Priority(100)]
final class NoStoreMiddleware implements HttpMiddleware
{
    public function __invoke(Request $request, HttpMiddlewareCallable $next): Response
    {
        $response = $next($request);

        return $response
            ->removeHeader('cache-control')
            ->addHeader('Cache-Control', 'no-store');
    }
}
