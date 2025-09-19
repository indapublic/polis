<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'body'];

    /**
     * @return HasMany<Comment>
    */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
