<?php

declare(strict_types=1);

namespace App\Domain\Articles\DTO;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class PaginatedArticles
{
    public function __construct(
        public LengthAwarePaginator $paginator
    ) {
    }
}
