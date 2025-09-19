<?php

declare(strict_types=1);

namespace App\Domain\Articles\Commands;

use App\CQRS\Contracts\Command;

final class CreateArticle implements Command
{
    public function __construct(
        public string $title,
        public string $body,
    ) {
    }
}
