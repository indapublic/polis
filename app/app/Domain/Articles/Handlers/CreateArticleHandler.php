<?php

declare(strict_types=1);

namespace App\Domain\Articles\Handlers;

use App\Domain\Articles\Commands\CreateArticle;
use App\Models\Article;

final class CreateArticleHandler
{
    public function __invoke(CreateArticle $c): Article
    {
        return Article::create([
            'title' => $c->title,
            'body'  => $c->body,
        ]);
    }
}
