<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles\Article;

use Spatie\LaravelData\Attributes\Validation\{Max, Sometimes, StringType};
use Spatie\LaravelData\Data;

final class UpdateRequest extends Data
{
    public function __construct(
        #[Sometimes, StringType, Max(255)] public ?string $title = null,
        #[Sometimes, StringType]           public ?string $body = null,
    ) {
    }
}
