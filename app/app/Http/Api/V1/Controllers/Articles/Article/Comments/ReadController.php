<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles\Article\Comments;

use App\CQRS\Bus\QueryBus;
use App\Domain\Comments\Queries\ListArticleComments;
use App\Http\Api\V1\Resources\CommentResource;
use App\Http\Controllers\AbstractController;
use App\Models\Article;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReadController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus
    ) {
    }

    public function __invoke(Article $article, ReadRequest $request): AnonymousResourceCollection
    {
        $pagination = $this->queryBus->ask(
            new ListArticleComments(
                $article->id,
                $request->page,
                $request->limit
            )
        );

        return CommentResource::collection($pagination->paginator);
    }
}
