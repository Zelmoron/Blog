@extends('layouts.app')

@section('title', 'Админка - Посты')

@section('content')
    <div class="d-flex justify-between align-center mb-4" style="flex-wrap: wrap; gap: 16px;">
        <h2 class="page-title" style="margin-bottom: 0;">Управление постами</h2>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-success">
            <svg style="width: 16px; height: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Создать пост
        </a>
    </div>

    <div class="card-static" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Статус</th>
                    <th>Дата публикации</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr>
                        <td style="color: var(--text-muted);">{{ $post->id }}</td>
                        <td style="font-weight: 500;">{{ $post->title }}</td>
                        <td>
                            <span class="badge badge-{{ $post->status }}">
                                @switch($post->status)
                                    @case('draft') Черновик @break
                                    @case('scheduled') Запланирован @break
                                    @case('published') Опубликован @break
                                    @case('unpublished') Снят @break
                                @endswitch
                            </span>
                        </td>
                        <td style="color: var(--text-secondary);">
                            @if($post->status === 'scheduled')
                                {{ $post->publish_at?->format('d.m.Y H:i') }}
                            @elseif($post->published_at)
                                {{ $post->published_at->format('d.m.Y H:i') }}
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-primary btn-sm">Редактировать</a>
                                @if($post->status !== 'published')
                                    <form action="{{ route('admin.posts.publish', $post) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Опубликовать</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm">Снять</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить пост?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            Нет постов
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $posts->links() }}

    <div class="mt-4 d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.comments.index') }}" class="btn btn-secondary">
            <svg style="width: 16px; height: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
            Все комментарии
        </a>
        <a href="{{ route('admin.comments.pending') }}" class="btn btn-warning">
            <svg style="width: 16px; height: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            На модерации
        </a>
    </div>
@endsection
