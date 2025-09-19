<?php

declare(strict_types=1);

namespace App\Domain\Comments\DTO;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class PaginatedComments
{
    public function __construct(
        public LengthAwarePaginator $paginator
    ) {
    }
}
