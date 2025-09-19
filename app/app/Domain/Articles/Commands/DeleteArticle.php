<?php

declare(strict_types=1);

namespace App\Domain\Articles\Commands;

use App\CQRS\Contracts\Command;

final class DeleteArticle implements Command
{
    public function __construct(public int $id)
    {
    }
}
