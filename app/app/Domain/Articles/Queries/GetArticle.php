<?php

declare(strict_types=1);

namespace App\Domain\Articles\Queries;

use App\CQRS\Contracts\Query;

final class GetArticle implements Query
{
    public function __construct(public int $id)
    {
    }
}
