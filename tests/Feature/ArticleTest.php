<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    public function test_user_can_create_article()
    {
        $articleData = [
            'title' => 'Test Article',
            'content' => 'This is a test article content.',
            'visibility' => 'public',
            'allow_comments' => true
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/articles', $articleData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'title',
                        'content',
                        'visibility',
                        'allow_comments',
                        'user'
                    ]
                ]);

        $this->assertDatabaseHas('articles', [
            'title' => 'Test Article',
            'user_id' => $this->user->id
        ]);
    }

    public function test_user_can_list_articles()
    {
        Article::factory()->count(3)->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/articles');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'current_page',
                        'data' => [
                            '*' => [
                                'id',
                                'title',
                                'content',
                                'visibility',
                                'user'
                            ]
                        ]
                    ]
                ]);
    }

    public function test_user_can_view_own_article()
    {
        $article = Article::factory()->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson("/api/articles/{$article->id}");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'title',
                        'content',
                        'visibility',
                        'user'
                    ]
                ]);
    }

    public function test_user_can_update_own_article()
    {
        $article = Article::factory()->create([
            'user_id' => $this->user->id
        ]);

        $updateData = [
            'title' => 'Updated Title',
            'content' => 'Updated content.'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->putJson("/api/articles/{$article->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Article updated successfully'
                ]);

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Updated Title'
        ]);
    }

    public function test_user_cannot_update_other_user_article()
    {
        $otherUser = User::factory()->create();
        $article = Article::factory()->create([
            'user_id' => $otherUser->id
        ]);

        $updateData = [
            'title' => 'Updated Title'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->putJson("/api/articles/{$article->id}", $updateData);

        $response->assertStatus(403);
    }

    public function test_user_can_delete_own_article()
    {
        $article = Article::factory()->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->deleteJson("/api/articles/{$article->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Article deleted successfully'
                ]);

        $this->assertDatabaseMissing('articles', [
            'id' => $article->id
        ]);
    }

    public function test_user_can_list_own_articles()
    {
        Article::factory()->count(2)->create([
            'user_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/articles/my');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'current_page',
                        'data'
                    ]
                ]);
    }
}
