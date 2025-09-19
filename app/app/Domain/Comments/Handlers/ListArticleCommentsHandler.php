<?php

declare(strict_types=1);

namespace App\Domain\Comments\Handlers;

use App\Domain\Comments\DTO\PaginatedComments;
use App\Domain\Comments\Queries\ListArticleComments;
use App\Models\Comment;

final class ListArticleCommentsHandler
{
    public function __invoke(ListArticleComments $q): PaginatedComments
    {
        $comments = Comment::query()
            ->where('article_id', $q->id)
            ->latest()
            ->paginate($q->limit, ['*'], 'page', $q->page);

        return new PaginatedComments($comments);
    }
}
