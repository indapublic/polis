<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles\Article;

use App\CQRS\Bus\CommandBus;
use App\Domain\Articles\Commands\UpdateArticle;
use App\Http\Api\V1\Resources\ArticleResource;
use App\Http\Controllers\AbstractController;

class UpdateController extends AbstractController
{
    public function __construct(
        private CommandBus $commands,
    ) {
    }

    public function __invoke(UpdateRequest $request): ArticleResource
    {
        $article = $this->commands->dispatch(
            new UpdateArticle(
                id: $request->string('id')->toString(),
                title: $request->string('title')->toString(),
                body:  $request->string('body')->toString(),
            )
        );

        return new ArticleResource($article);
    }
}
