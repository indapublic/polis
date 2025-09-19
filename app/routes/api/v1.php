<?php

declare(strict_types=1);

use App\Http\Api\V1\Controllers\Articles\Article\Comments\CreateController as ArticleCommentsCreate;
use App\Http\Api\V1\Controllers\Articles\Article\Comments\ReadController as ArticleCommentsRead;
use App\Http\Api\V1\Controllers\Articles\Article\DeleteController as ArticleDelete;
use App\Http\Api\V1\Controllers\Articles\Article\ReadController as ArticleRead;
use App\Http\Api\V1\Controllers\Articles\Article\UpdateController as ArticleUpdate;
use App\Http\Api\V1\Controllers\Articles\CreateController as ArticleCreate;
use App\Http\Api\V1\Controllers\Articles\ReadController as ArticlesRead;
use Illuminate\Support\Facades\Route;

Route::get('articles', ArticlesRead::class)->name('articles.read');
Route::post('articles', ArticleCreate::class)->name('article.create');
Route::get('articles/{article}', ArticleRead::class)->name('article.read')->where(['article' => '[0-9]+']);
Route::put('articles/{article}', ArticleUpdate::class)->name('article.update')->where(['article' => '[0-9]+']);
Route::delete('articles/{article}', ArticleDelete::class)->name('article.delete')->where(['article' => '[0-9]+']);
Route::get('articles/{article}/comments', ArticleCommentsRead::class)->name('articles.comments.read')->where(['article' => '[0-9]+']);
Route::post('articles/{article}/comments', ArticleCommentsCreate::class)->name('articles.comments.create')->where(['article' => '[0-9]+']);
