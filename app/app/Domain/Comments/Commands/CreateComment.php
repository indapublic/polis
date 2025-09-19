<?php

declare(strict_types=1);

namespace App\Domain\Comments\Commands;

use App\CQRS\Contracts\Command;

final class CreateComment implements Command
{
    public function __construct(
        public int $id,
        public string $author,
        public string $content,
    ) {
    }
}
