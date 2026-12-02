<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_index_shows_empty_state(): void
    {
        $this->get(route('news.index'))->assertOk()->assertSee('Новин поки немає.');
    }

    public function test_signed_in_users_can_publish_news_and_comment(): void
    {
        $author = User::factory()->create();
        $article = ['title' => 'Нова подія', 'body' => 'Подробиці події.'];

        $this->actingAs($author)->get(route('news.create'))->assertOk();
        $response = $this->post(route('news.store'), $article);
        $news = News::sole();

        $response->assertRedirect(route('news.show', $news));
        $this->assertDatabaseHas('news', $article + ['user_id' => $author->id]);
        $this->get(route('news.index'))->assertOk()->assertSee($article['title']);

        $commenter = User::factory()->create();
        $comment = ['body' => 'Дякую за новину!'];
        $this->actingAs($commenter)
            ->post(route('news.comments.store', $news), $comment)
            ->assertRedirect(route('news.show', $news).'#comments');

        $this->assertDatabaseHas('comments', $comment + ['news_id' => $news->id, 'user_id' => $commenter->id]);

        auth()->logout();

        $this->get(route('news.show', $news))->assertOk()
            ->assertSee($article['body'])
            ->assertSee($comment['body'])
            ->assertSee($commenter->name);
    }

    public function test_guests_can_read_but_cannot_publish(): void
    {
        $news = new News(['title' => 'Опублікована новина', 'body' => 'Текст']);
        $news->author()->associate(User::factory()->create());
        $news->save();

        $this->get(route('news.show', $news))->assertOk();
        $this->get(route('news.create'))->assertRedirect(route('login'));
        $this->post(route('news.store'), ['title' => 'Новина гостя', 'body' => 'Текст'])->assertRedirect(route('login'));
        $this->post(route('news.comments.store', $news), ['body' => 'Коментар гостя'])->assertRedirect(route('login'));
        $this->assertDatabaseCount('news', 1);
        $this->assertDatabaseEmpty('comments');
    }

    public function test_invalid_content_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)
            ->post(route('news.store'), ['title' => Str::repeat('а', 151), 'body' => ' '])
            ->assertSessionHasErrors(['title', 'body']);

        $this->assertDatabaseEmpty('news');
        $news = new News(['title' => 'Новина', 'body' => 'Текст']);
        $news->author()->associate($user);
        $news->save();

        $this->post(route('news.comments.store', $news), ['body' => ' '])->assertSessionHasErrors('body');
        $this->post(route('news.comments.store', $news->id + 1), ['body' => 'Текст'])->assertNotFound();
        $this->assertDatabaseEmpty('comments');
    }
}
