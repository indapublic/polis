<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles;

use App\CQRS\Bus\QueryBus;
use App\Domain\Articles\Queries\ListArticles;
use App\Http\Api\V1\Resources\ArticleResource;
use App\Http\Controllers\AbstractController;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReadController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus
    ) {
    }

    public function __invoke(ReadRequest $request): AnonymousResourceCollection
    {
        $pagination = $this->queryBus->ask(
            new ListArticles($request->page, $request->limit)
        );

        return ArticleResource::collection($pagination->paginator);
    }
}
