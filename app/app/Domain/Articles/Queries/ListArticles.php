<?php

declare(strict_types=1);

namespace App\Domain\Articles\Queries;

use App\CQRS\Contracts\Query;

final class ListArticles implements Query
{
    public function __construct(
        public int $page = 1,
        public int $limit = 10,
    ) {
    }
}
