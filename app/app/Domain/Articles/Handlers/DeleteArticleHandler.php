<?php

declare(strict_types=1);

namespace App\Domain\Articles\Handlers;

use App\Domain\Articles\Commands\DeleteArticle;
use App\Models\Article;

final class DeleteArticleHandler
{
    public function __invoke(DeleteArticle $c): void
    {
        $article = Article::findOrFail($c->id);
        $article->delete();
    }
}
