<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles;

use Spatie\LaravelData\Attributes\Validation\{Max, Required, StringType};
use Spatie\LaravelData\Data;

final class CreateRequest extends Data
{
    public function __construct(
        #[Required, StringType, Max(255)] public string $title,
        #[Required, StringType]           public string $body,
    ) {
    }
}
