<?php

declare(strict_types=1);

namespace App\Domain\Articles\Commands;

use App\CQRS\Contracts\Command;

final class UpdateArticle implements Command
{
    public function __construct(
        public int $id,
        public ?string $title = null,
        public ?string $body = null,
    ) {
    }
}
