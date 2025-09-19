<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'article_id' => $this->article_id,
            'author'     => $this->author ?? null,
            'content'    => $this->content,
            'created_at' => optional($this->created_at)->toISOString(),
        ];
    }
}
