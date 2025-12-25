@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <a href="{{ route('posts.index') }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Назад к списку
    </a>

    <article class="card-static">
        <h1 class="page-title" style="font-size: 2rem;">{{ $post->title }}</h1>
        <div class="post-meta" style="margin-top: 24px;">
            <span>
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                {{ $post->published_at->format('d.m.Y') }}
            </span>
            <span>
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                {{ $post->published_at->format('H:i') }}
            </span>
        </div>
        <div class="article-content mt-4" style="white-space: pre-wrap;">{{ $post->content }}</div>
    </article>

    <section class="card-static">
        <h3 style="margin-bottom: 24px;">
            <svg style="width: 20px; height: 20px; vertical-align: middle; margin-right: 8px; stroke: var(--accent);" viewBox="0 0 24 24" fill="none" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
            Комментарии ({{ $comments->count() }})
        </h3>

        @forelse($comments as $comment)
            <div class="comment">
                <div class="comment-header">
                    <div class="comment-avatar">{{ mb_strtoupper(mb_substr($comment->author_name, 0, 1)) }}</div>
                    <div>
                        <div class="comment-author">{{ $comment->author_name }}</div>
                        <div class="comment-date">{{ $comment->created_at->format('d.m.Y в H:i') }}</div>
                    </div>
                </div>
                <p class="comment-content">{{ $comment->content }}</p>
            </div>
        @empty
            <p class="text-muted" style="text-align: center; padding: 20px 0;">Пока нет комментариев. Будьте первым!</p>
        @endforelse
    </section>

    <section class="card-static">
        <h3 style="margin-bottom: 24px;">
            <svg style="width: 20px; height: 20px; vertical-align: middle; margin-right: 8px; stroke: var(--accent);" viewBox="0 0 24 24" fill="none" stroke-width="2">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
            </svg>
            Оставить комментарий
        </h3>
        <form action="{{ route('posts.comments.store', $post) }}" method="POST">
            @csrf
            <div class="d-flex gap-3" style="flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="author_name">Имя</label>
                    <input type="text" name="author_name" id="author_name" class="form-control" value="{{ old('author_name') }}" placeholder="Ваше имя" required>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="author_email">Email</label>
                    <input type="email" name="author_email" id="author_email" class="form-control" value="{{ old('author_email') }}" placeholder="email@example.com" required>
                </div>
            </div>
            <div class="form-group">
                <label for="content">Комментарий</label>
                <textarea name="content" id="content" class="form-control" placeholder="Напишите ваш комментарий..." required>{{ old('content') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <svg style="width: 16px; height: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="22" y1="2" x2="11" y2="13"></line>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
                Отправить
            </button>
        </form>
    </section>
@endsection
