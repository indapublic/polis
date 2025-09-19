<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles\Article;

use App\CQRS\Bus\QueryBus;
use App\Domain\Articles\Queries\GetArticle;
use App\Http\Api\V1\Resources\ArticleResource;
use App\Http\Controllers\AbstractController;
use App\Models\Article;

class ReadController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus
    ) {
    }

    public function __invoke(Article $article): ArticleResource
    {
        return new ArticleResource(
            $this->queryBus->ask(
                new GetArticle($article->id)
            )
        );
    }
}
