<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Dtos\ItemDto;
use App\Middlewares\ErrorMiddleware;
use App\Middlewares\NoStoreMiddleware;
use App\Repositories\ItemRepository;
use App\Routes\ItemRoutes;
use App\Services\ItemService;
use Tempest\Http\GenericResponse;
use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Http\Status;
use Tempest\Router\Delete;
use Tempest\Router\Get;
use Tempest\Router\Post;
use Tempest\Router\PreventCrossSiteRequestsMiddleware;
use Tempest\Router\Put;
use Tempest\Router\Stateless;
use Tempest\Router\WithMiddleware;
use Tempest\Router\WithoutMiddleware;

#[Stateless]
#[WithMiddleware(ErrorMiddleware::class, NoStoreMiddleware::class)]
final class ItemController
{
    public function __construct(private readonly ItemService $service) {}

    #[Get(ItemRoutes::COLLECTION)]
    public function all(): Response
    {
        return new GenericResponse(
            status: Status::OK,
            body: array_map(static fn ($item) => $item->toArray(), $this->service->all()),
        );
    }

    #[Get(ItemRoutes::ITEM)]
    public function get(int $id): Response
    {
        return new GenericResponse(status: Status::OK, body: $this->service->get($id)->toArray());
    }

    #[Post(ItemRoutes::COLLECTION)]
    #[WithoutMiddleware(PreventCrossSiteRequestsMiddleware::class)]
    public function create(Request $request): Response
    {
        $dto = ItemDto::fromBody($request->body);

        return new GenericResponse(status: Status::CREATED, body: $this->service->create($dto)->toArray());
    }

    #[Put(ItemRoutes::ITEM)]
    #[WithoutMiddleware(PreventCrossSiteRequestsMiddleware::class)]
    public function update(int $id, Request $request): Response
    {
        $current = $this->service->get($id);
        $dto = ItemDto::forUpdate($request->body, $current);

        return new GenericResponse(status: Status::OK, body: $this->service->update($current, $dto)->toArray());
    }

    #[Delete(ItemRoutes::ITEM)]
    #[WithoutMiddleware(PreventCrossSiteRequestsMiddleware::class)]
    public function delete(int $id): Response
    {
        $this->service->delete($id);

        return new GenericResponse(status: Status::NO_CONTENT);
    }
}
