<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        if ($post->status !== 'published') {
            abort(404);
        }

        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'author_email' => 'required|email|max:255',
            'content' => 'required|string|max:5000',
        ]);

        $post->comments()->create($validated);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Комментарий отправлен на модерацию');
    }
}
