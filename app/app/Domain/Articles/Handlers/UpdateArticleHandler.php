<?php

declare(strict_types=1);

namespace App\Domain\Articles\Handlers;

use App\Domain\Articles\Commands\UpdateArticle;
use App\Models\Article;

final class UpdateArticleHandler
{
    public function __invoke(UpdateArticle $c): Article
    {
        $article = Article::findOrFail($c->id);

        $data = array_filter([
            'title' => $c->title,
            'body'  => $c->body,
        ], static fn ($v) => !is_null($v));

        $article->update($data);

        return $article->refresh();
    }
}
