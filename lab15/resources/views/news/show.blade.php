@extends('layouts.app')
@section('title', $news->title)

@section('content')
    <a class="back" href="{{ route('news.index') }}">← До новин</a>
    <article class="story">
        <h1>{{ $news->title }}</h1>
        <p class="meta">
            <time datetime="{{ $news->created_at->toDateString() }}">{{ $news->created_at->format('d.m.Y') }}</time>
            <span>{{ $news->author->name }}</span>
        </p>
        <p class="body-text">{{ $news->body }}</p>
    </article>

    <section class="comments" id="comments" aria-labelledby="comments-title">
        <h2 id="comments-title">Коментарі</h2>
        @forelse ($news->comments as $comment)
            <article class="comment">
                <p class="meta">
                    <strong>{{ $comment->author->name }}</strong>
                    <time datetime="{{ $comment->created_at->toDateString() }}">{{ $comment->created_at->format('d.m.Y') }}</time>
                </p>
                <p class="body-text">{{ $comment->body }}</p>
            </article>
        @empty
            <p class="empty">Коментарів поки немає.</p>
        @endforelse

        @auth
            <form class="stack panel comment-form" method="POST" action="{{ route('news.comments.store', $news) }}">
                @csrf
                <div>
                    <label for="body">Ваш коментар</label>
                    <textarea id="body" name="body" rows="4" maxlength="2000" required>{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" />
                </div>
                <button type="submit" class="button">Додати коментар</button>
            </form>
        @else
            <p class="comment-form"><a href="{{ route('login') }}">Увійдіть</a>, щоб додати коментар.</p>
        @endauth
    </section>
@endsection
