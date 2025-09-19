<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_articles_with_pagination(): void
    {
        Article::factory()->count(10)->create();

        $this->get('/api/v1/articles?page=2&limit=5')
            ->assertOk()
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonCount(5, 'data');
    }

    public function test_show_article_with_comments(): void
    {
        $article = Article::factory()->create();
        Comment::factory()->count(3)->create(['article_id' => $article->id]);

        $this->get("/api/v1/articles/{$article->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $article->id)
            ->assertJsonCount(3, 'data.comments');
    }

    public function test_create_article_and_validation(): void
    {
        $this->post('/api/v1/articles', [])->assertStatus(302)->assertSessionHasErrors(['title','body']);

        $payload = ['title' => 'Заголовок','body' => 'Текст статьи'];
        $this->post('/api/v1/articles', $payload)
            ->assertCreated()
            ->assertJsonPath('data.title', 'Заголовок');

        $this->assertDatabaseHas('articles', $payload);
    }

    public function test_create_comment(): void
    {
        $article = Article::factory()->create();

        $payload = ['author' => 'Иван Царевич', 'content' => 'Отличная статья!'];
        $this->post("/api/v1/articles/{$article->id}/comments", $payload)
            ->assertCreated()
            ->assertJsonPath('data.article_id', $article->id);

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'author'     => 'Иван Царевич',
            'content'    => 'Отличная статья!',
        ]);
    }

    public function test_missing_article_404(): void
    {
        $this->get('/api/v1/articles/999999')->assertNotFound();
    }
}
