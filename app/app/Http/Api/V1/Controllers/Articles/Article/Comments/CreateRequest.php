<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles\Article\Comments;

use Spatie\LaravelData\Attributes\Validation\{Required, StringType};
use Spatie\LaravelData\Data;

final class CreateRequest extends Data
{
    public function __construct(
        #[Required, StringType] public string $author,
        #[Required, StringType] public string $content,
    ) {
    }
}
