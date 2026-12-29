<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Exceptions\ItemNotFoundException;
use App\Exceptions\ValidationException;
use Tempest\Http\GenericResponse;
use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Http\Status;
use Tempest\Router\HttpMiddleware;
use Tempest\Router\HttpMiddlewareCallable;

final class ErrorMiddleware implements HttpMiddleware
{
    public function __invoke(Request $request, HttpMiddlewareCallable $next): Response
    {
        try {
            return $next($request);
        } catch (ValidationException $exception) {
            return new GenericResponse(status: Status::UNPROCESSABLE_CONTENT, body: [
                'message' => $exception->getMessage(),
                'errors' => $exception->errors,
            ]);
        } catch (ItemNotFoundException $exception) {
            return new GenericResponse(status: Status::NOT_FOUND, body: ['message' => $exception->getMessage()]);
        } catch (\Throwable) {
            return new GenericResponse(status: Status::INTERNAL_SERVER_ERROR, body: [
                'message' => 'An unexpected error occurred.',
            ]);
        }
    }
}
