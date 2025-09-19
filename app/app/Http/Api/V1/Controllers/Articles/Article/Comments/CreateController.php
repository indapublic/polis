<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles\Article\Comments;

use App\CQRS\Bus\CommandBus;
use App\Domain\Comments\Commands\CreateComment;
use App\Http\Api\V1\Resources\CommentResource;
use App\Http\Controllers\AbstractController;
use App\Models\Article;

class CreateController extends AbstractController
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {
    }

    public function __invoke(Article $article, CreateRequest $request): CommentResource
    {
        $comment = $this->commandBus->dispatch(
            new CreateComment(
                id: $article->id,
                author: $request->author,
                content: $request->content
            )
        );

        return new CommentResource($comment);
    }
}
