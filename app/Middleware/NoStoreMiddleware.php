<?php

namespace App\Middleware;

use Tempest\Discovery\SkipDiscovery;
use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Router\HttpMiddleware;
use Tempest\Router\HttpMiddlewareCallable;
use Tempest\Support\Priority;

#[SkipDiscovery]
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
