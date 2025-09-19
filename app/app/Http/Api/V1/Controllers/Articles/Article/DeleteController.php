<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles\Article;

use App\CQRS\Bus\CommandBus;
use App\Domain\Articles\Commands\DeleteArticle;
use App\Http\Controllers\AbstractController;
use App\Models\Article;
use Illuminate\Http\Response;

class DeleteController extends AbstractController
{
    public function __construct(
        private readonly CommandBus $commandBus
    ) {
    }

    public function __invoke(Article $article): Response
    {
        $this->commandBus->dispatch(
            new DeleteArticle(
                $article->id
            )
        );

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
