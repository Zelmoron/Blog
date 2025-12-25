@extends('layouts.app')

@section('title', 'Редактировать пост')

@section('content')
    <a href="{{ route('admin.posts.index') }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Назад к списку
    </a>

    <h2 class="page-title">Редактировать пост</h2>

    <div class="card-static">
        <form action="{{ route('admin.posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Заголовок</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $post->title) }}" placeholder="Введите заголовок поста" required>
            </div>
            <div class="form-group">
                <label for="content">Содержание</label>
                <textarea name="content" id="content" class="form-control" style="min-height: 250px;" placeholder="Напишите текст поста..." required>{{ old('content', $post->content) }}</textarea>
            </div>
            <div class="d-flex gap-3" style="flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="status">Статус</label>
                    <select name="status" id="status" class="form-control">
                        <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Черновик</option>
                        <option value="scheduled" {{ old('status', $post->status) === 'scheduled' ? 'selected' : '' }}>Запланировать</option>
                        <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Опубликован</option>
                        <option value="unpublished" {{ old('status', $post->status) === 'unpublished' ? 'selected' : '' }}>Снят с публикации</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="publish_at">Дата публикации</label>
                    <input type="datetime-local" name="publish_at" id="publish_at" class="form-control" value="{{ old('publish_at', $post->publish_at?->format('Y-m-d\TH:i')) }}">
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <svg style="width: 16px; height: 16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Сохранить
                </button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
@endsection
