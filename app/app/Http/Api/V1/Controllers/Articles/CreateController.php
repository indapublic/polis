<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles;

use App\CQRS\Bus\CommandBus;
use App\Domain\Articles\Commands\CreateArticle;
use App\Http\Api\V1\Resources\ArticleResource;
use App\Http\Controllers\AbstractController;

class CreateController extends AbstractController
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    public function __invoke(CreateRequest $request): ArticleResource
    {
        $article = $this->commandBus->dispatch(
            new CreateArticle(
                title: $request->title,
                body:  $request->body
            )
        );

        return new ArticleResource($article);
    }
}
