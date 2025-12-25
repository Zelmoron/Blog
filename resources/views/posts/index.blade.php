@extends('layouts.app')

@section('title', 'Блог - Главная')

@section('content')
    <h2 class="page-title">Последние публикации</h2>

    @forelse($posts as $post)
        <a href="{{ route('posts.show', $post) }}" class="card post-card">
            <h3>{{ $post->title }}</h3>
            <div class="post-meta">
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
            <p class="post-excerpt">{{ Str::limit($post->content, 300) }}</p>
            <span class="read-more">
                Читать далее
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </span>
        </a>
    @empty
        <div class="card-static empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            <p>Пока нет опубликованных постов</p>
        </div>
    @endforelse

    {{ $posts->links() }}
@endsection
