<?php

declare(strict_types=1);

namespace App\Domain\Comments\Queries;

use App\CQRS\Contracts\Query;

final class ListArticleComments implements Query
{
    public function __construct(public int $id, public int $page, public int $limit)
    {
    }
}
