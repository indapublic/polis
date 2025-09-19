<?php

declare(strict_types=1);

namespace App\Domain\Articles\Handlers;

use App\Domain\Articles\DTO\PaginatedArticles;
use App\Domain\Articles\Queries\ListArticles;
use App\Models\Article;

final class ListArticlesHandler
{
    public function __invoke(ListArticles $q): PaginatedArticles
    {
        $articles = Article::query()
            ->withCount('comments')
            ->latest()
            ->paginate($q->limit, ['*'], 'page', $q->page);

        return new PaginatedArticles($articles);
    }
}
