<?php

declare(strict_types=1);

namespace App\Domain\Articles\Handlers;

use App\Domain\Articles\Queries\GetArticle;
use App\Models\Article;

final class GetArticleHandler
{
    public function __invoke(GetArticle $q): Article
    {
        return Article::with('comments')->findOrFail($q->id);
    }
}
