@extends('layouts.app')

@section('title', 'Админка - Комментарии')

@section('content')
    <a href="{{ route('admin.posts.index') }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Назад к постам
    </a>

    <div class="d-flex justify-between align-center mb-4" style="flex-wrap: wrap; gap: 16px;">
        <h2 class="page-title" style="margin-bottom: 0;">Все комментарии</h2>
        <a href="{{ route('admin.comments.pending') }}" class="btn btn-warning">
            <svg style="width: 16px; height: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            На модерации
        </a>
    </div>

    <div class="card-static" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пост</th>
                    <th>Автор</th>
                    <th>Комментарий</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($comments as $comment)
                    <tr>
                        <td style="color: var(--text-muted);">{{ $comment->id }}</td>
                        <td style="font-weight: 500;">{{ Str::limit($comment->post->title, 30) }}</td>
                        <td>{{ $comment->author_name }}</td>
                        <td style="color: var(--text-secondary);">{{ Str::limit($comment->content, 50) }}</td>
                        <td>
                            <span class="badge badge-{{ $comment->status }}">
                                @switch($comment->status)
                                    @case('pending') На модерации @break
                                    @case('approved') Одобрен @break
                                    @case('rejected') Отклонен @break
                                @endswitch
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">
                                @if($comment->status !== 'approved')
                                    <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Одобрить</button>
                                    </form>
                                @endif
                                @if($comment->status !== 'rejected')
                                    <form action="{{ route('admin.comments.reject', $comment) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm">Отклонить</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить комментарий?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            Нет комментариев
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $comments->links() }}
@endsection
