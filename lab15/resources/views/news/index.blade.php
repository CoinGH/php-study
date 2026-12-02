@extends('layouts.app')

@section('content')
    <h1>Новини</h1>

    <div class="news-list">
        @forelse ($articles as $article)
            <article class="entry">
                <p class="meta">
                    <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time>
                    <span>{{ $article->author->name }}</span>
                </p>
                <h2><a href="{{ route('news.show', $article) }}">{{ $article->title }}</a></h2>
                <p>{{ \Illuminate\Support\Str::limit($article->body, 220) }}</p>
            </article>
        @empty
            <p class="empty">Новин поки немає.</p>
        @endforelse
    </div>
@endsection
