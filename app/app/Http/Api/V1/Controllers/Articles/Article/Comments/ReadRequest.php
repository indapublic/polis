<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Controllers\Articles\Article\Comments;

use Spatie\LaravelData\Attributes\Validation\{IntegerType, Min};
use Spatie\LaravelData\Data;

final class ReadRequest extends Data
{
    public function __construct(
        #[IntegerType, Min(1)] public int $page = 1,
        #[IntegerType, Min(1)] public int $limit = 10
    ) {
    }
}
