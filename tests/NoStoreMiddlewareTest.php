<?php

declare(strict_types=1);

namespace Tests;

use App\Middlewares\NoStoreMiddleware;
use PHPUnit\Framework\TestCase;
use Tempest\Http\GenericResponse;
use Tempest\Http\Method;
use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Http\Status;
use Tempest\Http\Stubs\RequestStub;
use Tempest\Router\HttpMiddlewareCallable;

final class NoStoreMiddlewareTest extends TestCase
{
    public function test_it_replaces_existing_cache_control_header_with_no_store(): void
    {
        $request = new RequestStub(Method::GET, '/items/1');
        $response = new GenericResponse(
            status: Status::OK,
            headers: ['cache-control' => 'public, max-age=3600'],
        );
        $middleware = new NoStoreMiddleware();

        $result = $middleware(
            $request,
            new HttpMiddlewareCallable(static fn (Request $request): Response => $response),
        );

        $this->assertSame(['no-store'], $result->getHeader('Cache-Control')?->values);
    }
}
