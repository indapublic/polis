<?php

declare(strict_types=1);

namespace App\Http\Api\V1\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'body'       => $this->body,
            'created_at' => optional($this->created_at)->toISOString(),

            'comments'       => CommentResource::collection($this->whenLoaded('comments')),
            'comments_count' => $this->when(isset($this->comments_count), $this->comments_count),

            'links' => [
                'self'     => route('api.v1.articles.read', $this->id),
                'comments' => route('api.v1.articles.comments.read', $this->id),
            ],
        ];
    }
}
