<?php

declare(strict_types=1);

namespace App\Domain\Comments\Handlers;

use App\Domain\Comments\Commands\CreateComment;
use App\Models\Comment;

final class CreateCommentHandler
{
    public function __invoke(CreateComment $c): Comment
    {
        return Comment::create([
            'article_id' => $c->id,
            'author'     => $c->author,
            'content'    => $c->content
        ]);
    }
}
