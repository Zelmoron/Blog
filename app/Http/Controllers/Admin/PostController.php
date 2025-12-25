<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(15);

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,scheduled,published',
            'publish_at' => 'nullable|date|after:now',
        ]);

        if ($validated['status'] === 'scheduled' && empty($validated['publish_at'])) {
            return back()->withErrors(['publish_at' => 'Укажите дату публикации']);
        }

        $post = Post::create($validated);

        if ($validated['status'] === 'published') {
            $post->publish();
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Пост создан');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,scheduled,published,unpublished',
            'publish_at' => 'nullable|date',
        ]);

        if ($validated['status'] === 'scheduled' && empty($validated['publish_at'])) {
            return back()->withErrors(['publish_at' => 'Укажите дату публикации']);
        }

        $wasPublished = $post->status === 'published';
        $post->update($validated);

        if (!$wasPublished && $validated['status'] === 'published') {
            $post->publish();
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Пост обновлен');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Пост удален');
    }

    public function publish(Post $post)
    {
        $post->publish();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Пост опубликован');
    }

    public function unpublish(Post $post)
    {
        $post->unpublish();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Пост снят с публикации');
    }
}
